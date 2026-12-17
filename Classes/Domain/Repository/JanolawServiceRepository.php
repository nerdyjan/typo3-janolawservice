<?php

declare(strict_types=1);

namespace Janolaw\Janolawservice\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * The repository for JanolawServices
 *
 * @extends Repository<\Janolaw\Janolawservice\Domain\Model\JanolawService>
 */
class JanolawServiceRepository extends Repository
{
    public function findByJanolawServiceParams($language, $type, $userid, $shopid, $pdf): QueryResultInterface
    {
        $query = $this->createQuery();
        // The records are a cache per janolaw document and are always stored in the default language
        // on pid 0. Without this, a page in another site language (e.g. /en/) finds no record and
        // creates a new one (and a new plugin registration at janolaw) on every uncached call.
        $query->getQuerySettings()
            ->setRespectStoragePage(false)
            ->setRespectSysLanguage(false);
        $query->setOrderings(['uid' => QueryInterface::ORDER_ASCENDING]);
        $query->matching(
            $query->logicalAnd(
                $query->equals('legacyLanguage', $language),
                $query->equals('userid', (int)$userid),
                $query->equals('shopid', (int)$shopid),
                $query->equals('type', $type),
                $query->equals('pdf', $pdf)
            )
        );

        return $query->execute();
    }
}
