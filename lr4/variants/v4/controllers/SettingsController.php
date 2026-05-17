<?php
class SettingsController extends Controller 
{
    public function execute(): void 
    {
        $message = '';

        if ($this->request->getMethod() === 'POST') {
            $action = $this->request->getParam('action', '');

            // 1. Обробка кольору фону (Сесії)
            if ($action === 'set_color') {
                $color = $this->request->getParam('bg_color', '#FFFFFF');
                $_SESSION['bg_color'] = $color;
                $message = "Колір фону успішно змінено у сесії!";
            }

            // 2. Обробка вітання (Cookie)
            if ($action === 'set_greeting') {
                $name = trim($this->request->getParam('user_name', ''));
                $gender = $this->request->getParam('user_gender', 'ЧОЛ');

                if ($name !== '') {
                    setcookie('user_name', $name, time() + (30 * 24 * 60 * 60), "/");
                    setcookie('user_gender', $gender, time() + (30 * 24 * 60 * 60), "/");
                    $message = "Налаштування вітання збережено в Cookie на 30 днів!";
                    
                    // Оновлюємо глобальні масиви, щоб зміни застосувалися миттєво без перезавантаження
                    $_COOKIE['user_name'] = $name;
                    $_COOKIE['user_gender'] = $gender;
                } else {
                    // Якщо ім'я порожнє — видаляємо кукі
                    setcookie('user_name', '', time() - 3600, "/");
                    setcookie('user_gender', '', time() - 3600, "/");
                    unset($_COOKIE['user_name']);
                    unset($_COOKIE['user_gender']);
                    $message = "Вітання скинуто.";
                }
            }
        }

        $this->view->renderPage('settings/color', [
            'message' => $message
        ], 'Налаштування сайту');
    }
}
