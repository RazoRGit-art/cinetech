<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Movie;
use App\Form\MovieType;
use App\Repository\CategoryRepository;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    #[Route('/catalogue', name: 'app_movie_index', methods: ['GET'])]
    public function index(MovieRepository $movieRepository, CategoryRepository $categoryRepository): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $movieRepository->findAllWithCategory(),
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
            'currentCategory' => null,
        ]);
    }

    // ValueResolver natif : {id} est converti en entité Category (404 automatique si absente).
    #[Route('/catalogue/categorie/{id}', name: 'app_movie_by_category', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function byCategory(Category $category, MovieRepository $movieRepository, CategoryRepository $categoryRepository): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $movieRepository->findAllWithCategory($category),
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
            'currentCategory' => $category,
        ]);
    }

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
    public function show(Movie $movie): Response
    {
        return $this->render('movie/show.html.twig', ['movie' => $movie]);
    }
}
