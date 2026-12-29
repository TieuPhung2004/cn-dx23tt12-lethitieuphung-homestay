<?php
/**
 * Controller Trang chủ & Giới thiệu Homestay TV.
 */

require_once dirname(__DIR__) . '/models/RoomModel.php';
require_once dirname(__DIR__) . '/models/AmenityModel.php';
require_once dirname(__DIR__) . '/models/ReviewModel.php';

class HomeController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index(): void
    {
        $roomModel = new RoomModel($this->pdo);
        $amenityModel = new AmenityModel($this->pdo);
        $reviewModel = new ReviewModel($this->pdo);

        $featuredRooms = $roomModel->getFeatured(4);
        $allRooms = $roomModel->getAll();
        $amenities = $amenityModel->getActive();
        $reviews = $reviewModel->getApproved(4);
        $reviewSummary = $reviewModel->getSummary();

        $minPrice = 0;
        foreach ($allRooms as $r) {
            $p = (int) $r['price_per_night'];
            if ($minPrice === 0 || $p < $minPrice) {
                $minPrice = $p;
            }
        }

        render_view('home', [
            'pageTitle'     => 'Trang chủ - ' . APP_NAME,
            'activeNav'     => 'home',
            'featuredRooms' => $featuredRooms,
            'totalRooms'    => count($allRooms),
            'minPrice'      => $minPrice,
            'amenities'     => $amenities,
            'reviews'       => $reviews,
            'reviewSummary' => $reviewSummary,
        ]);
    }
}
