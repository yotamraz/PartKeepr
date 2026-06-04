<?php

namespace PartKeepr\CronLoggerBundle\Controller;

use FOS\RestBundle\Controller\AbstractFOSRestController;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Component\HttpFoundation\Response;

class CronRunnerController extends AbstractFOSRestController
{
    /**
     * @Route("/api/cron/run")
     */
    public function runCronsAction()
    {
        $this->get('partkeepr.cronlogger_service')->runCrons();

        return new Response('', 200);
    }
}
