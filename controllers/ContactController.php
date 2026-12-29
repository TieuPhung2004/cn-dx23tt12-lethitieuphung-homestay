<?php
/**
 * Controller Trang Liên hệ & Góp ý khách hàng.
 */

require_once dirname(__DIR__) . '/models/ContactModel.php';
require_once dirname(__DIR__) . '/models/AmenityModel.php';

class ContactController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index(): void
    {
        $contactModel = new ContactModel($this->pdo);
        $amenityModel = new AmenityModel($this->pdo);

        $form = [
            'full_name' => '',
            'phone'     => '',
            'email'     => '',
            'subject'   => '',
            'message'   => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Phiên làm việc không hợp lệ (CSRF). Vui lòng thử lại.';
            }

            $form = [
                'full_name' => trim((string) ($_POST['full_name'] ?? '')),
                'phone'     => trim((string) ($_POST['phone'] ?? '')),
                'email'     => trim((string) ($_POST['email'] ?? '')),
                'subject'   => trim((string) ($_POST['subject'] ?? '')),
                'message'   => trim((string) ($_POST['message'] ?? '')),
            ];

            if (mb_strlen($form['full_name']) < 2) {
                $errors[] = 'Vui lòng nhập họ tên của bạn.';
            }
            if (!is_valid_phone($form['phone'])) {
                $errors[] = 'Vui lòng nhập số điện thoại hợp lệ (9–12 chữ số).';
            }
            if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Địa chỉ email không đúng định dạng.';
            }
            if (mb_strlen($form['subject']) < 3) {
                $errors[] = 'Vui lòng nhập tiêu đề liên hệ.';
            }
            if (mb_strlen($form['message']) < 8) {
                $errors[] = 'Vui lòng nhập nội dung chi tiết hơn (tối thiểu 8 ký tự).';
            }

            if (empty($errors)) {
                $contactModel->create($form);
                set_flash('success', 'Cảm ơn bạn đã gửi liên hệ! Đội ngũ Homestay TV sẽ phản hồi trong thời gian sớm nhất.');
                redirect_to(url_page('contact'));
            }
        }

        render_view('contact', [
            'pageTitle' => 'Liên hệ & Vị trí - ' . APP_NAME,
            'activeNav' => 'contact',
            'form'      => $form,
            'errors'    => $errors,
            'amenities' => array_slice($amenityModel->getActive(), 0, 4),
        ]);
    }
}
