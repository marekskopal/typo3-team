<?php

declare(strict_types=1);

namespace MarekSkopal\MsTeam\Domain\Model;

use TYPO3\CMS\Extbase\Domain\Model\Category;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

class Member extends AbstractEntity
{
    protected string $firstName = '';

    protected string $lastName = '';

    protected string $position = '';

    protected string $about = '';

    protected string $email = '';

    protected string $phone = '';

    protected string $linkedInUrl = '';

    protected string $websiteUrl = '';

    /** @var ObjectStorage<FileReference> */
    protected ObjectStorage $images;

    /** @var ObjectStorage<Category> */
    protected ObjectStorage $categories;

    protected bool $top = false;

    public function __construct()
    {
        $this->images = new ObjectStorage();
        $this->categories = new ObjectStorage();
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function getAbout(): string
    {
        return $this->about;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getLinkedInUrl(): string
    {
        return $this->linkedInUrl;
    }

    public function getWebsiteUrl(): string
    {
        return $this->websiteUrl;
    }

    /** @return ObjectStorage<FileReference> */
    public function getImages(): ObjectStorage
    {
        return $this->images;
    }

    public function getImageMain(): ?FileReference
    {
        foreach ($this->images as $image) {
            return $image;
        }
        return null;
    }

    /** @return ObjectStorage<Category> */
    public function getCategories(): ObjectStorage
    {
        return $this->categories;
    }

    public function getPrimaryCategory(): ?Category
    {
        foreach ($this->categories as $category) {
            return $category;
        }
        return null;
    }

    public function isTop(): bool
    {
        return $this->top;
    }
}
