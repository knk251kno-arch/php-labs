<?php
class GuestbookController extends Controller 
{
    public function execute(): void 
    {
        $filePath = __DIR__ . '/../data/comments.txt';
        $error = '';

        // Обробка відправки форми
        if ($this->request->getMethod() === 'POST') {
            $name = trim($this->request->getParam('name', ''));
            $comment = trim($this->request->getParam('comment', ''));

            if ($name !== '' && $comment !== '') {
                // Замінюємо переноси рядків та знаки |, щоб не зламати структуру файлу
                $name = str_replace(['|', "\r", "\n"], [' ', ' ', ' '], $name);
                $comment = str_replace(['|', "\r", "\n"], [' ', ' ', ' '], $comment);
                
                $date = date('Y-m-d H:i:s');
                $line = "{$date}|{$name}|{$comment}" . PHP_EOL;

                // Записуємо у файл (додаємо в кінець)
                file_put_contents($filePath, $line, FILE_APPEND | LOCK_EX);
                
                // Перенаправляємо на цю ж сторінку, щоб уникнути повторного відправлення форми при F5
                header('Location: guestbook');
                exit;
            } else {
                $error = "Будь ласка, заповніть усі поля!";
            }
        }

        // Читання коментарів із файлу
        $comments = [];
        if (file_exists($filePath)) {
            $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            // Розвертаємо масив, щоб нові коментарі були зверху
            $lines = array_reverse($lines); 
            
            foreach ($lines as $line) {
                $parts = explode('|', $line);
                if (count($parts) === 3) {
                    $comments[] = [
                        'date' => $parts[0],
                        'name' => $parts[1],
                        'comment' => $parts[2]
                    ];
                }
            }
        }

        $this->view->renderPage('guestbook/index', [
            'comments' => $comments,
            'error' => $error
        ], 'Гостьова книга');
    }
}
