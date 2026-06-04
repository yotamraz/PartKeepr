<?php

namespace PartKeepr\CronLoggerBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use PartKeepr\CoreBundle\Entity\BaseEntity;

/**
 * Holds a project attachment.
 */
#[ORM\Table]
#[ORM\UniqueConstraint(name: 'cronjob', columns: ['cronjob'])]
#[ORM\Entity]
class CronLogger extends BaseEntity
{
    /**
     * @var \DateTime
     */
    #[ORM\Column(type: 'datetime')]
    private $lastRunDate;

    /**
     * @var string
     */
    #[ORM\Column(type: 'string')]
    private $cronjob;

    /**
     * Sets the last run date and time for this entry.
     *
     * @param \DateTime $date The date and time
     */
    public function setLastRunDate(\DateTime $date)
    {
        $this->lastRunDate = $date;
    }

    /**
     * Returns the date and time for this entry.
     *
     * @return \DateTime the date and time for this entry
     */
    public function getLastRunDate()
    {
        return $this->lastRunDate;
    }

    /**
     * Sets the cronjob for this entry.
     *
     * @param string $cronjob the title for this entry
     */
    public function setCronjob($cronjob)
    {
        $this->cronjob = $cronjob;
    }

    /**
     * Returns the cronjob for this entry.
     *
     * @return string the title
     */
    public function getCronjob()
    {
        return $this->cronjob;
    }
}
