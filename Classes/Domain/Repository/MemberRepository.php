<?php

declare(strict_types=1);

namespace MarekSkopal\MsTeam\Domain\Repository;

use MarekSkopal\MsTeam\Domain\Model\Member;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/** @extends Repository<Member> */
class MemberRepository extends Repository
{
    /** @return QueryResultInterface<int, Member> */
    public function findAllOrdered(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->setOrderings([
            'top' => QueryInterface::ORDER_DESCENDING,
            'sorting' => QueryInterface::ORDER_ASCENDING,
        ]);
        return $query->execute();
    }

    /** @return QueryResultInterface<int, Member> */
    public function findAllOrderedBySorting(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->setOrderings(['sorting' => QueryInterface::ORDER_ASCENDING]);
        return $query->execute();
    }

    /** @return QueryResultInterface<int, Member> */
    public function findAllOrderedByUid(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->setOrderings(['uid' => QueryInterface::ORDER_ASCENDING]);
        return $query->execute();
    }

    /** @return QueryResultInterface<int, Member> */
    public function findAllOrderedAlphabetically(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->setOrderings([
            'last_name' => QueryInterface::ORDER_ASCENDING,
            'first_name' => QueryInterface::ORDER_ASCENDING,
        ]);
        return $query->execute();
    }

    /** @return QueryResultInterface<int, Member> */
    public function findAllOrderedTopOnly(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->matching($query->equals('top', true));
        $query->setOrderings(['sorting' => QueryInterface::ORDER_ASCENDING]);
        return $query->execute();
    }

    /** @return QueryResultInterface<int, Member> */
    public function findAllOrderedTopOnlyByUid(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->matching($query->equals('top', true));
        $query->setOrderings(['uid' => QueryInterface::ORDER_ASCENDING]);
        return $query->execute();
    }

    /** @return QueryResultInterface<int, Member> */
    public function findAllOrderedTopOnlyAlphabetically(): QueryResultInterface
    {
        $query = $this->createQuery();
        $query->matching($query->equals('top', true));
        $query->setOrderings([
            'last_name' => QueryInterface::ORDER_ASCENDING,
            'first_name' => QueryInterface::ORDER_ASCENDING,
        ]);
        return $query->execute();
    }
}
