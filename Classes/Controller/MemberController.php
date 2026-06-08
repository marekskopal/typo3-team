<?php

declare(strict_types=1);

namespace MarekSkopal\MsTeam\Controller;

use MarekSkopal\MsTeam\Domain\Model\Member;
use MarekSkopal\MsTeam\Domain\Repository\MemberRepository;
use Psr\Http\Message\ResponseInterface;

class MemberController extends ActionController
{
    public function __construct(private readonly MemberRepository $memberRepository)
    {
    }

    public function listAction(): ResponseInterface
    {
        /**
         * @var array{
         *     showOnlyTop?: int,
         *     ordering?: string,
         *  } $settings
         */
        $settings = $this->settings;

        $showOnlyTop = (bool) ($settings['showOnlyTop'] ?? 0);
        $ordering = $settings['ordering'] ?? 'topSorting';
        $members = match (true) {
            $showOnlyTop && $ordering === 'uid' => $this->memberRepository->findAllOrderedTopOnlyByUid(),
            $showOnlyTop && $ordering === 'alphabetically' => $this->memberRepository->findAllOrderedTopOnlyAlphabetically(),
            $showOnlyTop => $this->memberRepository->findAllOrderedTopOnly(),
            $ordering === 'sorting' => $this->memberRepository->findAllOrderedBySorting(),
            $ordering === 'uid' => $this->memberRepository->findAllOrderedByUid(),
            $ordering === 'alphabetically' => $this->memberRepository->findAllOrderedAlphabetically(),
            default => $this->memberRepository->findAllOrdered(),
        };
        $this->view->assign('members', $members);

        return $this->htmlResponse();
    }

    public function showAction(Member $member): ResponseInterface
    {
        $this->view->assign('member', $member);

        return $this->htmlResponse();
    }
}
