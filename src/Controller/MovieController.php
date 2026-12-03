<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use App\Form\MovieType;
use App\Form\ReviewType;
use App\Repository\CategoryRepository;
use App\Repository\MovieRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class MovieController extends AbstractController
{
    #[Route('/catalogue', name: 'app_movie_index', methods: ['GET'])]
    public function index(
        MovieRepository $movieRepository,
        CategoryRepository $categoryRepository,
        // ?note=4 : note minimale, validée entre 0 et 5 (404 sinon).
        #[MapQueryParameter(options: ['min_range' => 0, 'max_range' => 5])] ?float $note = null,
    ): Response {
        return $this->renderCatalogue($movieRepository, $categoryRepository, null, $note);
    }

    // ValueResolver natif : {id} est converti en entité Category (404 automatique si absente).
    #[Route('/catalogue/categorie/{id}', name: 'app_movie_by_category', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function byCategory(
        Category $category,
        MovieRepository $movieRepository,
        CategoryRepository $categoryRepository,
        #[MapQueryParameter(options: ['min_range' => 0, 'max_range' => 5])] ?float $note = null,
    ): Response {
        return $this->renderCatalogue($movieRepository, $categoryRepository, $category, $note);
    }

    private function renderCatalogue(MovieRepository $movieRepository, CategoryRepository $categoryRepository, ?Category $category, ?float $note): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $movieRepository->findAllWithCategory($category, $note),
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
            'currentCategory' => $category,
            'currentNote' => $note,
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/catalogue/nouveau', name: 'app_movie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $movie = new Movie();
        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($movie);
            $em->flush();
            $this->addFlash('success', 'Le film a bien été créé.');

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/new.html.twig', ['form' => $form]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/catalogue/{id}/modifier', name: 'app_movie_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Movie $movie, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Les modifications ont été enregistrées.');

            return $this->redirectToRoute('app_movie_show', ['id' => $movie->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/edit.html.twig', ['form' => $form, 'movie' => $movie]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/catalogue/{id}/supprimer', name: 'app_movie_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Movie $movie, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($movie);
            $em->flush();
            $this->addFlash('warning', 'Film supprimé.');
        }

        return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
    }

    // ValueResolver natif : {id} est converti en entité Movie (404 automatique si absent).
    #[Route('/catalogue/{id}', name: 'app_movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Movie $movie, ReviewRepository $reviewRepository): Response
    {
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
            'reviews' => $reviewRepository->findByMovieWithAuthor($movie),
            'reviewForm' => $this->isGranted('ROLE_USER') ? $this->createReviewForm($movie, new Review($this->getUser(), $movie)) : null,
        ]);
    }

    // Publication d'un avis : réservée aux connectés, l'auteur est toujours le compte connecté.
    #[Route('/catalogue/{id}/avis', name: 'app_movie_review', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function review(Movie $movie, #[CurrentUser] User $user, Request $request, EntityManagerInterface $em, ReviewRepository $reviewRepository): Response
    {
        $review = new Review($user, $movie);
        $form = $this->createReviewForm($movie, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($review);
            $em->flush();
            $this->addFlash('success', 'Merci, ton avis est publié.');

            return $this->redirectToRoute('app_movie_show', ['id' => $movie->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
            'reviews' => $reviewRepository->findByMovieWithAuthor($movie),
            'reviewForm' => $form,
        ]);
    }

    private function createReviewForm(Movie $movie, Review $review): FormInterface
    {
        return $this->createForm(ReviewType::class, $review, [
            'action' => $this->generateUrl('app_movie_review', ['id' => $movie->getId()]),
        ]);
    }
}
