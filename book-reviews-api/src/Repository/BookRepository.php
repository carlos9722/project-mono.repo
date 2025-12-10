<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Obtiene todos los libros con su calificación promedio calculada.
     * 
     * @return array Array de libros con average_rating calculado
     */
    public function findAllWithAverageRating(): array
    {
        $qb = $this->createQueryBuilder('b')
            ->select('b.id', 'b.title', 'b.author', 'b.publishedYear', 'AVG(r.rating) as average_rating')
            ->leftJoin('b.reviews', 'r')
            ->groupBy('b.id')
            ->orderBy('b.title', 'ASC');

        $results = $qb->getQuery()->getResult();

        // Formatear el resultado
        return array_map(function ($item) {
            return [
                'id' => $item['id'],
                'title' => $item['title'],
                'author' => $item['author'],
                'published_year' => $item['publishedYear'],
                // Si no hay reseñas, average_rating será null
                // Lo convertimos a float o dejamos null según el caso
                'average_rating' => $item['average_rating'] !== null 
                    ? round((float)$item['average_rating'], 1) 
                    : null
            ];
        }, $results);
    }

}