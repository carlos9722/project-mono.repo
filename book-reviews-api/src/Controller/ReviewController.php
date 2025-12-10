<?php

namespace App\Controller;

use App\Entity\Review;
use App\Repository\BookRepository;
use App\Repository\ReviewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ReviewController extends AbstractController
{
    #[Route('/api/reviews', name: 'api_reviews_create', methods: ['POST'])]
    public function create(
        Request $request,
        BookRepository $bookRepository,
        ReviewRepository $reviewRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        // Decodificar el JSON del request
        $data = json_decode($request->getContent(), true);

        if ($data === null) {
            return $this->json([
                'error' => 'Invalid JSON format'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Validar que book_id esté presente
        if (!isset($data['book_id'])) {
            return $this->json([
                'error' => 'book_id is required'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Buscar el libro
        $book = $bookRepository->find($data['book_id']);

        if (!$book) {
            return $this->json([
                'error' => 'Book not found with id: ' . $data['book_id']
            ], Response::HTTP_BAD_REQUEST);
        }

        // Crear la reseña
        $review = new Review();
        $review->setBook($book);

        // Setear rating si está presente
        if (isset($data['rating'])) {
            $review->setRating($data['rating']);
        }

        // Setear comment si está presente
        if (isset($data['comment'])) {
            $review->setComment($data['comment']);
        }

        // Validar la entidad
        $errors = $validator->validate($review);

        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }

            return $this->json([
                'error' => 'Validation failed',
                'details' => $errorMessages
            ], Response::HTTP_BAD_REQUEST);
        }

        // Guardar la reseña
        $reviewRepository->save($review);

        // Retornar respuesta exitosa
        return $this->json([
            'id' => $review->getId(),
            'book_id' => $review->getBook()->getId(),
            'rating' => $review->getRating(),
            'comment' => $review->getComment(),
            'created_at' => $review->getCreatedAt()->format('Y-m-d H:i:s')
        ], Response::HTTP_CREATED);
    }
}