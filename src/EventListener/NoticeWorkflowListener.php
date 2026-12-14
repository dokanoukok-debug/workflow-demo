<?php

namespace App\EventListener;

use App\Entity\Notice;
use Symfony\Component\Workflow\Attribute\AsCompletedListener;
use Symfony\Component\Workflow\Attribute\AsGuardListener;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Symfony\Component\Workflow\Event\GuardEvent;
use Symfony\Component\Workflow\TransitionBlocker;

class NoticeWorkflowListener
{
    // Règle métier : on ne soumet pas une notice sans description
    #[AsGuardListener(workflow: 'publication_notice', transition: 'soumettre')]
    public function verifierDescription(GuardEvent $event): void
    {
        /** @var Notice $notice */
        $notice = $event->getSubject();

        if (trim((string) $notice->getDescription()) === '') {
            $event->addTransitionBlocker(
                new TransitionBlocker('Impossible de soumettre : la description est vide.', 'description_vide')
            );
        }
    }

    // Effet de bord : on date la publication
    #[AsCompletedListener(workflow: 'publication_notice', transition: 'publier')]
    public function dater(CompletedEvent $event): void
    {
        /** @var Notice $notice */
        $notice = $event->getSubject();
        $notice->setPublieeLe(new \DateTimeImmutable());
    }
}
