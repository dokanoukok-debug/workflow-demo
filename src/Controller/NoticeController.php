<?php

namespace App\Controller;

use App\Entity\Notice;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Workflow\WorkflowInterface;

#[Route('/notices')]
class NoticeController extends AbstractController
{
    // #[Target] indique à Symfony quelle machine à états injecter (son nom dans workflow.yaml)
    public function __construct(
        #[Target('publication_notice')] private WorkflowInterface $workflow,
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('', name: 'notice_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('notice/index.html.twig', [
            'notices' => $this->em->getRepository(Notice::class)->findAll(),
        ]);
    }

    #[Route('/nouvelle', name: 'notice_new', methods: ['POST'])]
    public function new(Request $request): Response
    {
        $notice = (new Notice())
            ->setTitre($request->request->getString('titre', 'Sans titre'))
            ->setDescription($request->request->getString('description') ?: null);

        $this->em->persist($notice);
        $this->em->flush();

        return $this->redirectToRoute('notice_index');
    }

    #[Route('/{id}/{transition}', name: 'notice_transition', methods: ['POST'])]
    public function transition(int $id, string $transition): Response
    {
        $notice = $this->em->getRepository(Notice::class)->find($id)
            ?? throw $this->createNotFoundException();

        $workflow = $this->workflow;

        if ($workflow->can($notice, $transition)) {
            $workflow->apply($notice, $transition);   // change le statut + déclenche les événements
            $this->em->flush();
            $this->addFlash('success', sprintf('« %s » : transition "%s" appliquée.', $notice->getTitre(), $transition));
        } else {
            foreach ($workflow->buildTransitionBlockerList($notice, $transition) as $blocker) {
                $this->addFlash('danger', $blocker->getMessage());
            }
        }

        return $this->redirectToRoute('notice_index');
    }
}
