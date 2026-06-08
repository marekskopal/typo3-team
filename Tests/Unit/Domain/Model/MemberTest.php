<?php

declare(strict_types=1);

namespace MarekSkopal\MsTeam\Tests\Unit\Domain\Model;

use MarekSkopal\MsTeam\Domain\Model\Member;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

final class MemberTest extends TestCase
{
    private Member $member;

    protected function setUp(): void
    {
        $this->member = new Member();
    }

    public function testFirstNameDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getFirstName());
    }

    public function testLastNameDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getLastName());
    }

    public function testPositionDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getPosition());
    }

    public function testAboutDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getAbout());
    }

    public function testEmailDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getEmail());
    }

    public function testPhoneDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getPhone());
    }

    public function testLinkedInUrlDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getLinkedInUrl());
    }

    public function testWebsiteUrlDefaultsToEmptyString(): void
    {
        self::assertSame('', $this->member->getWebsiteUrl());
    }

    public function testTopDefaultsToFalse(): void
    {
        self::assertFalse($this->member->isTop());
    }

    public function testImagesDefaultsToEmptyObjectStorage(): void
    {
        self::assertInstanceOf(ObjectStorage::class, $this->member->getImages());
        self::assertSame(0, $this->member->getImages()->count());
    }

    public function testCategoriesDefaultsToEmptyObjectStorage(): void
    {
        self::assertInstanceOf(ObjectStorage::class, $this->member->getCategories());
        self::assertSame(0, $this->member->getCategories()->count());
    }

    public function testGetImageMainReturnsNullWhenNoImagesSet(): void
    {
        self::assertNull($this->member->getImageMain());
    }

    public function testGetImageMainReturnsFirstImage(): void
    {
        $firstImage = new FileReference();
        $secondImage = new FileReference();
        $storage = new ObjectStorage();
        $storage->attach($firstImage);
        $storage->attach($secondImage);

        $this->member->_setProperty('images', $storage);

        self::assertSame($firstImage, $this->member->getImageMain());
    }

    public function testGetPrimaryCategoryReturnsNullWhenNoCategoriesSet(): void
    {
        self::assertNull($this->member->getPrimaryCategory());
    }

    public function testGetFullNameCombinesFirstAndLastName(): void
    {
        $this->member->_setProperty('firstName', 'Jane');
        $this->member->_setProperty('lastName', 'Doe');

        self::assertSame('Jane Doe', $this->member->getFullName());
    }

    public function testGetFullNameTrimsWhenOnlyOneNameSet(): void
    {
        $this->member->_setProperty('firstName', '');
        $this->member->_setProperty('lastName', 'Doe');

        self::assertSame('Doe', $this->member->getFullName());
    }
}
