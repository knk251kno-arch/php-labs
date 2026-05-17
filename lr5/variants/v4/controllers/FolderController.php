<?php
class FolderController extends Controller 
{
    public function execute(): void 
    {
        $baseDir = __DIR__ . '/../data/users/';
        $error = '';
        $success = '';
        $action = $this->request->getParam('action', 'view');

        if ($this->request->getMethod() === 'POST') {
            $login = preg_replace('/[^a-zA-Z0-9_-]/', '', $this->request->getParam('login', ''));
            $password = trim($this->request->getParam('password', ''));

            if (empty($login) || empty($password)) {
                $error = "Логін та пароль не повинні бути порожніми!";
            } 
            elseif ($action === 'create') {
                $userDir = $baseDir . $login;
                if (file_exists($userDir)) {
                    $error = "Помилка: користувач з таким логіном вже має створений каталог!";
                } else {
                    // Створюємо головну папку та підпапки
                    mkdir($userDir, 0777, true);
                    $subFolders = ['video', 'music', 'photo'];
                    
                    foreach ($subFolders as $sub) {
                        $subPath = "$userDir/$sub";
                        mkdir($subPath, 0777, true);
                        // Створюємо по 2-3 файли
                        file_put_contents("$subPath/file1.txt", "Вміст файлу 1 у розділі $sub");
                        file_put_contents("$subPath/file2.txt", "Вміст файлу 2 у розділі $sub");
                        file_put_contents("$subPath/readme.md", "# Інформація про $sub");
                    }
                    $success = "Каталог для користувача '{$login}' та підпапки з файлами успішно створено!";
                }
            } 
            elseif ($action === 'delete') {
                $userDir = $baseDir . $login;
                if (!file_exists($userDir) || !is_dir($userDir)) {
                    $error = "Помилка: каталог користувача '{$login}' не знайдено!";
                } else {
                    $this->deleteDir($userDir);
                    $success = "Каталог користувача '{$login}' та весь його вміст повністю видалено!";
                }
            }
        }

        // Отримуємо список існуючих каталогів
        $existingUsers = [];
        if (is_dir($baseDir)) {
            foreach (scandir($baseDir) as $item) {
                if ($item !== '.' && $item !== '..' && is_dir($baseDir . $item)) {
                    $existingUsers[] = $item;
                }
            }
        }

        $this->view->renderPage('folder/create', [
            'error' => $error,
            'success' => $success,
            'existingUsers' => $existingUsers
        ], 'Робота з каталогами');
    }

    // Рекурсивна функція видалення папки з файлами
    private function deleteDir(string $dirPath): void 
    {
        if (!is_dir($dirPath)) return;
        $items = scandir($dirPath);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') continue;
            $currentPath = $dirPath . '/' . $item;
            if (is_dir($currentPath)) {
                $this->deleteDir($currentPath);
            } else {
                unlink($currentPath);
            }
        }
        rmdir($dirPath);
    }
}
