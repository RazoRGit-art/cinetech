<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\User;
use App\Entity\WatchlistItem;
use App\Form\WatchlistItemType;
use App\Repository\WatchlistItemRepository;
use App\Security\Voter\WatchlistItemVoter;
use App\Service\WatchlistStats;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
#[Route('/watchlist')]
final class WatchlistController extends AbstractController
{
    #[Route('', name: 'app_watchlist_index', methods: ['GET'])]
    public function index(#[CurrentUser] User $user, WatchlistItemRepository $repository, WatchlistStats $stats): Response
    {
        $items = $repository->findByOwnerWithMovie($user);

        return $this->render('watchlist/index.html.twig', [
            'items' => $items,
            'stats' => $stats->compute($items),
        ]);
    }

    #[Route('/ajouter/{id}', name: 'app_watchlist_add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(Movie $movie, #[CurrentUser] User $user, Request $request, WatchlistItemRepository $repository, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('watchlist_add'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            return $this->redirectToRoute('app_movie_show', ['id' => $movie->getId()], Response::HTTP_SEE_OTHER);
        }

        if (null === $repository->findOneBy(['owner' => $user, 'movie' => $movie])) {
            $em->persist(new WatchlistItem($user, $movie));
            $em->flush();
            $this->addFlash('success', 'Film ajouté à ta watchlist.');
        } else {
            $this->addFlash('warning', 'Ce film est déjà dans ta watchlist.');
        }

        return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/modifier', name: 'app_watchlist_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted(WatchlistItemVoter::MANAGE, 'item')]
    public function edit(WatchlistItem $item, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(WatchlistItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Watchlist mise à jour.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('watchlist/edit.html.twig', ['form' => $form, 'item' => $item]);
    }

    #[Route('/{id}/retirer', name: 'app_watchlist_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted(WatchlistItemVoter::MANAGE, 'item')]
    public function delete(WatchlistItem $item, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('watchlist_delete'.$item->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($item);
            $em->flush();
            $this->addFlash('warning', 'Film retiré de ta watchlist.');
        }

        return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
    }
}
