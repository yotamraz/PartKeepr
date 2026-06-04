<?php
/**
 * Created by PhpStorm.
 * User: felicitus
 * Date: 10/25/17
 * Time: 11:01 PM.
 */

namespace PartKeepr\CoreBundle\EventListener;

use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use PartKeepr\DoctrineReflectionBundle\Exception\EntityInUseException;
use PartKeepr\DoctrineReflectionBundle\Services\DeletionService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\GetResponseForExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Handle referential integrity errors.
 */
class RequestExceptionListener
{
    const FORMAT = 'jsonld';

    /**
     * @var object IRI converter service (was Dunglas\ApiBundle\Api\IriConverter)
     */
    private $iriConverter;

    /**
     * @var DeletionService
     */
    private $deletionService;

    public function __construct(
        $iriConverter = null,
        ?DeletionService $deletionService = null
    ) {
        $this->iriConverter = $iriConverter;
        $this->deletionService = $deletionService;
    }

    /**
     * @param GetResponseForExceptionEvent $event
     */
    public function onKernelException(GetResponseForExceptionEvent $event)
    {
        $request = $event->getRequest();
        if (!$request->attributes->has('_resource_type') || self::FORMAT !== $request->attributes->get('_api_format')) {
            return;
        }

        $exception = $event->getException();
        $headers = [];

        if ($exception instanceof ForeignKeyConstraintViolationException) {
            if ($this->iriConverter !== null) {
                $item = $this->iriConverter->getItemFromIri($request->getRequestUri());
            } else {
                $item = null;
            }

            if ($item !== null) {
                $usedIn = $this->deletionService->findUndeletableUsages($item);
                $data = new EntityInUseException((string) $item, $usedIn);
            } else {
                $data = new EntityInUseException('unknown', []);
            }

            $status = Response::HTTP_FAILED_DEPENDENCY;

            $event->setResponse(new Response(
                json_encode($data),
                $status,
                $headers
            ));
        } else {
            if ($exception instanceof HttpException) {
                $status = $exception->getStatusCode();
                $headers = $exception->getHeaders();
            } else {
                $status = Response::HTTP_INTERNAL_SERVER_ERROR;
            }
            $event->setResponse(new JsonResponse(
                ['message' => $exception->getMessage()],
                $status,
                $headers
            ));
        }
    }
}
