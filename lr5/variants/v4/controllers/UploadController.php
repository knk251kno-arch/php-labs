<?php
class UploadController extends Controller 
{
    public function execute(): void 
    {
        $uploadDir = __DIR__ . '/../data/uploads/';
        $error = '';
        $success = '';

        if ($this->request->getMethod() === 'POST' && isset($_FILES['pizza_image'])) {
            $file = $_FILES['pizza_image'];

            // Перевірка на помилки завантаження
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = "Помилка при завантаженні файлу.";
            } else {
                $fileSize = $file['size'];
                $fileTmp = $file['tmp_name'];
                $fileName = basename($file['name']);
                
                // Отримуємо розширення файлу
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExts = ['jpeg', 'jpg', 'png', 'gif', 'webp'];

                // 1. Перевірка типу/розширення файлу
                if (!in_array($fileExt, $allowedExts)) {
                    $error = "Дозволені лише формати JPEG, PNG, GIF та WebP!";
                }
                // 2. Перевірка розміру (до 5 МБ = 5 * 1024 * 1024 байт)
                elseif ($fileSize > 5242880) {
                    $error = "Максимальний розмір файлу — 5 МБ!";
                } 
                else {
                    // Генеруємо унікальне ім'я, щоб уникнути перезапису файлів з однаковою назвою
                    $newFileName = uniqid('pizza_', true) . '.' . $fileExt;
                    $targetFile = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmp, $targetFile)) {
                        $success = "Зображення успішно завантажено в галерею!";
                    } else {
                        $error = "Не вдалося зберегти завантажений файл.";
                    }
                }
            }
        }

        // Скануємо папку на наявність зображень для галереї
        $images = [];
        if (is_dir($uploadDir)) {
            $files = scandir($uploadDir);
            foreach ($files as $f) {
                if ($f !== '.' && $f !== '..' && is_file($uploadDir . $f)) {
                    // Перевіряємо, чи це картинка за розширенням
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $images[] = 'data/uploads/' . $f;
                    }
                }
            }
        }

        $this->view->renderPage('upload/index', [
            'images' => $images,
            'error' => $error,
            'success' => $success
        ], 'Галерея піци');
    }
}
