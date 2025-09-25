<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }

#[Route('/showAuthor/{name}', name: 'app_showAuthor')]
    public function showAuthor ($name) {
    return $this->render('author/Show.html.twig', [
            'name' => $name,
        ]);
    }

    #[Route('/listAuthors', name: 'app_listAuthors ')]
    public function listAuthors  () {
        $titre = "liste des auteurs : " ;
        $authors = array(
    array('id' => 1, 'picture' => '/images/Victor_Hugo_001.png','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),
    array('id' => 2, 'picture' => '/images/Victor_Hugo_001.png','username' => ' William Shakespeare', 'email' =>  ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
    array('id' => 3, 'picture' => '/images/Victor_Hugo_001.png','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
    );
    return $this->render('author/list.html.twig', [
            'authors' => $authors, 
            'titre' => $titre
        ]);
    }
}
