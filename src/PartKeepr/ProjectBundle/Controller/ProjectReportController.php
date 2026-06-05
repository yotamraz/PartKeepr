<?php

namespace PartKeepr\ProjectBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use PartKeepr\CoreBundle\Action\ActionUtilTrait;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use PartKeepr\ProjectBundle\Entity\ProjectPart;
use PartKeepr\ProjectBundle\Entity\Report;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;

class ProjectReportController extends AbstractFOSRestController
{
    use ActionUtilTrait;

    private SerializerInterface $apiSerializer;
    private EntityManagerInterface $entityManager;
    private $partService;

    public function __construct(
        SerializerInterface $apiSerializer,
        EntityManagerInterface $entityManager,
        $partService
    ) {
        $this->apiSerializer = $apiSerializer;
        $this->entityManager = $entityManager;
        $this->partService = $partService;
    }

    /**
     * @param Request $request
     *
     * @throws \Exception Thrown if parameters are formatted incorrectly
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function createReportAction(Request $request)
    {
        list($resourceType, $format) = $this->extractAttributes($request);
        $report = $this->apiSerializer->deserialize(
            $request->getContent(),
            $resourceType->getEntityClass(),
            $format,
            $resourceType->getDenormalizationContext()
        );

        /**
         * @var $report Report
         */
        foreach ($report->getReportProjects() as $reportProject) {
            foreach ($reportProject->getProject()->getParts() as $projectPart) {
                if ($projectPart->getOverageType() === ProjectPart::OVERAGE_TYPE_PERCENT) {
                    $overage = $reportProject->getQuantity() * $projectPart->getQuantity() * ($projectPart->getOverage(
                            ) / 100);
                } else {
                    $overage = $projectPart->getOverage();
                }

                $quantity = $reportProject->getQuantity() * $projectPart->getQuantity() + $overage;
                $report->addPartQuantity($projectPart->getPart(), $projectPart, $quantity);
            }
        }

        $this->entityManager->persist($report);
        $this->entityManager->flush();

        $response = new \Symfony\Component\HttpFoundation\Response(
            $this->get('serializer')->serialize(
                $report,
                'jsonld'
            )
        );

        $response->headers->set("Content-Type", "text/json");

        return $response;
    }

    /**
     * @param Request $request
     *
     * @throws \Exception Thrown if parameters are formatted incorrectly
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function getReportAction(Request $request, $id)
    {
        /**
         * @var $report Report
         */
        $report = $this->entityManager->getRepository(
            "PartKeeprProjectBundle:Report"
        )->find($id);
        $this->calculateMissingParts($report);
        $this->prepareMetaPartInformation($report);

        $response = new \Symfony\Component\HttpFoundation\Response(
            $this->get('serializer')->serialize(
                $report,
                'jsonld'
            )
        );

        $response->headers->set("Content-Type", "text/json");

        return $response;
    }

    public function calculateMissingParts(Report $report)
    {
        foreach ($report->getReportParts() as $reportPart) {
            $missing = $reportPart->getQuantity() - $reportPart->getPart()->getStockLevel();

            if ($missing < 0) {
                $missing = 0;
            }

            $reportPart->setMissing($missing);
        }
    }

    public function prepareMetaPartInformation(Report $report)
    {
        foreach ($report->getReportParts() as $reportPart) {
            $subParts = [];

            if ($reportPart->getPart()->isMetaPart()) {
                $matchingParts = $this->partService->getMatchingMetaParts(
                    $reportPart->getPart()
                );
                foreach ($matchingParts as $matchingPart) {
                    $subParts[] = $this->get('serializer')->normalize(
                        $matchingPart,
                        'jsonld'
                    );
                }
                $reportPart->setMetaPart(true);
                $reportPart->setSubParts($subParts);
            }
        }
    }
}
