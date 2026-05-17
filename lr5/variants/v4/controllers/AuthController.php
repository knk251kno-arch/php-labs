<?php
class AuthController extends Controller 
{
    public function execute(): void 
    {
        $db = Database::getConnection();
        $action = $this->request->getParam('action', 'login');
        $error = '';
        $success = '';

        // Перевіряємо, чи користувач вже авторизований
        $userId = $_SESSION['user_id'] ?? null;

        // 1. ВИХІД ІЗ СИСТЕМИ
        if ($action === 'logout') {
            unset($_SESSION['user_id']);
            unset($_SESSION['user_login']);
            header("Location: auth?action=login");
            exit;
        }

        // 2. РЕЄСТРАЦІЯ КОРИСТУВАЧА
        if ($action === 'register') {
            $u = [
                'login' => '', 'password' => '', 'email' => '', 'first_name' => '',
                'last_name' => '', 'phone' => '', 'city' => '', 'gender' => 'ЧОЛ',
                'about' => '', 'birthday' => '', 'website' => ''
            ];

            if ($this->request->getMethod() === 'POST') {
                foreach ($u as $key => $val) {
                    if ($key === 'gender') {
                        $u[$key] = $this->request->getParam($key, 'ЧОЛ');
                    } else {
                        $u[$key] = trim($this->request->getParam($key, ''));
                    }
                }

                // Валідація
                if ($u['login'] === '' || $u['password'] === '' || $u['email'] === '' || $u['first_name'] === '' || $u['last_name'] === '') {
                    $error = "Логін, Пароль, E-mail, Ім'я та Прізвище є обов'язковими!";
                } elseif (strlen($u['password']) < 8) {
                    $error = "Пароль має містити щонайменше 8 символів!";
                } elseif (!filter_var($u['email'], FILTER_VALIDATE_EMAIL)) {
                    $error = "Некоректний формат електронної пошти!";
                } else {
                    try {
                        // Перевірка унікальності логіну
                        $stmt = $db->prepare("SELECT id FROM users WHERE login = :login");
                        $stmt->execute(['login' => $u['login']]);
                        if ($stmt->fetch()) {
                            $error = "Користувач з таким логіном вже зареєстрований!";
                        } else {
                            // Вставляємо рівно 12 полів (id генерується автоматично)
                            $sql = "INSERT INTO users (login, password, email, first_name, last_name, phone, city, gender, about, birthday, website) 
                                    VALUES (:login, :password, :email, :first_name, :last_name, :phone, :city, :gender, :about, :birthday, :website)";
                            $stmt = $db->prepare($sql);
                            $stmt->execute([
                                'login' => $u['login'],
                                'password' => password_hash($u['password'], PASSWORD_DEFAULT),
                                'email' => $u['email'],
                                'first_name' => $u['first_name'],
                                'last_name' => $u['last_name'],
                                'phone' => $u['phone'],
                                'city' => $u['city'],
                                'gender' => $u['gender'],
                                'about' => $u['about'] !== '' ? $u['about'] : null,
                                'birthday' => $u['birthday'] !== '' ? $u['birthday'] : null,
                                'website' => $u['website'] !== '' ? $u['website'] : null
                            ]);
                            header("Location: auth?action=login&success=registered");
                            exit;
                        }
                    } catch (PDOException $e) {
                        $error = "Помилка бази даних: " . $e->getMessage();
                    }
                }
            }
            $this->view->renderPage('auth/register', ['error' => $error, 'u' => $u], 'Реєстрація');
            return;
        }

        // 3. ВХІД У СИСТЕМУ
        if ($action === 'login') {
            if ($userId) {
                header("Location: auth?action=profile");
                exit;
            }

            if ($this->request->getParam('success', '') === 'registered') {
                $success = "Ви успішно зареєструвалися! Тепер ви можете увійти.";
            }

            if ($this->request->getMethod() === 'POST') {
                $login = trim($this->request->getParam('login', ''));
                $password = trim($this->request->getParam('password', ''));

                try {
                    $stmt = $db->prepare("SELECT * FROM users WHERE login = :login");
                    $stmt->execute(['login' => $login]);
                    $user = $stmt->fetch();

                    if ($user && password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_login'] = $user['login'];
                        header("Location: auth?action=profile");
                        exit;
                    } else {
                        $error = "Невірний логін або пароль!";
                    }
                } catch (PDOException $e) {
                    $error = "Помилка авторизації: " . $e->getMessage();
                }
            }
            $this->view->renderPage('auth/login', ['error' => $error, 'success' => $success], 'Вхід');
            return;
        }

        // ЗАХИСТ ІНШИХ СТОРІНОК (Потрібна авторизація)
        if (!$userId) {
            header("Location: auth?action=login");
            exit;
        }

        // Отримуємо актуальні дані авторизованого користувача
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch();
        } catch (PDOException $e) {
            die("Помилка бази даних: " . $e->getMessage());
        }

        // 4. ПЕРЕГЛЯД ПРОФІЛЮ
        if ($action === 'profile') {
            if ($this->request->getParam('success', '') === 'updated') {
                $success = "Ваш профіль успішно оновлено!";
            }
            $this->view->renderPage('auth/profile', ['user' => $user, 'success' => $success], 'Мій профіль');
            return;
        }

        // 5. РЕДАКУВАННЯ ПРОФІЛЮ
        if ($action === 'edit') {
            if ($this->request->getMethod() === 'POST') {
                $user['email'] = trim($this->request->getParam('email', ''));
                $user['first_name'] = trim($this->request->getParam('first_name', ''));
                $user['last_name'] = trim($this->request->getParam('last_name', ''));
                $user['phone'] = trim($this->request->getParam('phone', ''));
                $user['city'] = trim($this->request->getParam('city', ''));
                $user['gender'] = $this->request->getParam('gender', 'ЧОЛ');
                $user['about'] = trim($this->request->getParam('about', ''));
                $user['birthday'] = trim($this->request->getParam('birthday', ''));
                $user['website'] = trim($this->request->getParam('website', ''));

                if ($user['email'] === '' || $user['first_name'] === '' || $user['last_name'] === '') {
                    $error = "Поля E-mail, Ім'я та Прізвище є обов'язковими!";
                } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
                    $error = "Некоректний формат електронної пошти!";
                } else {
                    try {
                        $sql = "UPDATE users SET email = :email, first_name = :first_name, last_name = :last_name, 
                                phone = :phone, city = :city, gender = :gender, about = :about, birthday = :birthday, website = :website WHERE id = :id";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([
                            'id' => $userId,
                            'email' => $user['email'],
                            'first_name' => $user['first_name'],
                            'last_name' => $user['last_name'],
                            'phone' => $user['phone'],
                            'city' => $user['city'],
                            'gender' => $user['gender'],
                            'about' => $user['about'] !== '' ? $user['about'] : null,
                            'birthday' => $user['birthday'] !== '' ? $user['birthday'] : null,
                            'website' => $user['website'] !== '' ? $user['website'] : null
                        ]);
                        header("Location: auth?action=profile&success=updated");
                        exit;
                    } catch (PDOException $e) {
                        $error = "Помилка при оновленні: " . $e->getMessage();
                    }
                }
            }
            $this->view->renderPage('auth/edit', ['error' => $error, 'u' => $user], 'Редагувати профіль');
            return;
        }

        // 6. ВИДАЛЕННЯ АКАУНТУ
        if ($action === 'delete') {
            if ($this->request->getMethod() === 'POST' && $this->request->getParam('confirm_delete', '') === 'yes') {
                try {
                    $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
                    $stmt->execute(['id' => $userId]);
                    unset($_SESSION['user_id']);
                    unset($_SESSION['user_login']);
                    header("Location: auth?action=login");
                    exit;
                } catch (PDOException $e) {
                    $error = "Не вдалося видалити акаунт: " . $e->getMessage();
                }
            }
            $this->view->renderPage('auth/delete', ['error' => $error], 'Видалення акаунту');
        }
    }
}
