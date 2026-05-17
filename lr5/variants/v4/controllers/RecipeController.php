<?php
class RecipeController extends Controller 
{
    public function execute(): void 
    {
        $db = Database::getConnection();
        $action = $this->request->getParam('action', 'list');
        $error = '';
        $success = '';

        // 1. ВИДАЛЕННЯ ПІЦИ
        if ($action === 'delete') {
            $id = (int)$this->request->getParam('id', 0);
            if ($id > 0) {
                try {
                    $stmt = $db->prepare("DELETE FROM pizzas WHERE id = :id");
                    $stmt->execute(['id' => $id]);
                    header("Location: recipe?success=deleted");
                    exit;
                } catch (PDOException $e) {
                    $error = "Помилка видалення запису: " . $e->getMessage();
                }
            }
        }

        // 2. ДОДАВАННЯ ПІЦИ
        if ($action === 'create') {
            $pizzaData = [
                'name' => '', 'size' => 'середня', 'price' => '', 
                'ingredients' => '', 'weight_g' => ''
            ];

            if ($this->request->getMethod() === 'POST') {
                $pizzaData['name'] = trim($this->request->getParam('name', ''));
                $pizzaData['size'] = $this->request->getParam('size', 'середня');
                $pizzaData['price'] = trim($this->request->getParam('price', ''));
                $pizzaData['ingredients'] = trim($this->request->getParam('ingredients', ''));
                $pizzaData['weight_g'] = trim($this->request->getParam('weight_g', ''));

                if ($pizzaData['name'] === '' || $pizzaData['price'] === '' || $pizzaData['ingredients'] === '' || $pizzaData['weight_g'] === '') {
                    $error = "Усі поля форми є обов'язковими для заповнення!";
                } elseif (!is_numeric($pizzaData['price']) || (float)$pizzaData['price'] <= 0) {
                    $error = "Ціна повинна бути додатним числом!";
                } elseif (!is_numeric($pizzaData['weight_g']) || (int)$pizzaData['weight_g'] <= 0) {
                    $error = "Вага повинна бути додатним цілим числом!";
                } else {
                    try {
                        $stmt = $db->prepare("INSERT INTO pizzas (name, size, price, ingredients, weight_g) VALUES (:name, :size, :price, :ingredients, :weight_g)");
                        $stmt->execute([
                            'name' => $pizzaData['name'],
                            'size' => $pizzaData['size'],
                            'price' => (float)$pizzaData['price'],
                            'ingredients' => $pizzaData['ingredients'],
                            'weight_g' => (int)$pizzaData['weight_g']
                        ]);
                        header("Location: recipe?success=created");
                        exit;
                    } catch (PDOException $e) {
                        $error = "Помилка бази даних при додаванні: " . $e->getMessage();
                    }
                }
            }

            $this->view->renderPage('recipe/create', ['error' => $error, 'pizza' => $pizzaData], 'Додати піцу');
            return;
        }

        // 3. РЕДАКУВАННЯ ПІЦИ
        if ($action === 'edit') {
            $id = (int)$this->request->getParam('id', 0);
            try {
                $stmt = $db->prepare("SELECT * FROM pizzas WHERE id = :id");
                $stmt->execute(['id' => $id]);
                $pizzaData = $stmt->fetch();
            } catch (PDOException $e) {
                die("Критична помилка: " . $e->getMessage());
            }

            if (!$pizzaData) {
                die("Запис з ID $id не знайдено.");
            }

            if ($this->request->getMethod() === 'POST') {
                $pizzaData['name'] = trim($this->request->getParam('name', ''));
                $pizzaData['size'] = $this->request->getParam('size', 'середня');
                $pizzaData['price'] = trim($this->request->getParam('price', ''));
                $pizzaData['ingredients'] = trim($this->request->getParam('ingredients', ''));
                $pizzaData['weight_g'] = trim($this->request->getParam('weight_g', ''));

                if ($pizzaData['name'] === '' || $pizzaData['price'] === '' || $pizzaData['ingredients'] === '' || $pizzaData['weight_g'] === '') {
                    $error = "Усі поля форми є обов'язковими для заповнення!";
                } elseif (!is_numeric($pizzaData['price']) || (float)$pizzaData['price'] <= 0) {
                    $error = "Ціна повинна бути додатним числом!";
                } elseif (!is_numeric($pizzaData['weight_g']) || (int)$pizzaData['weight_g'] <= 0) {
                    $error = "Вага повинна бути додатним цілим числом!";
                } else {
                    try {
                        $stmt = $db->prepare("UPDATE pizzas SET name = :name, size = :size, price = :price, ingredients = :ingredients, weight_g = :weight_g WHERE id = :id");
                        $stmt->execute([
                            'id' => $id,
                            'name' => $pizzaData['name'],
                            'size' => $pizzaData['size'],
                            'price' => (float)$pizzaData['price'],
                            'ingredients' => $pizzaData['ingredients'],
                            'weight_g' => (int)$pizzaData['weight_g']
                        ]);
                        header("Location: recipe?success=updated");
                        exit;
                    } catch (PDOException $e) {
                        $error = "Помилка бази даних при оновленні: " . $e->getMessage();
                    }
                }
            }

            $this->view->renderPage('recipe/edit', ['error' => $error, 'pizza' => $pizzaData, 'id' => $id], 'Редагувати піцу');
            return;
        }

        // 4. СПИСОК ВСІХ ПІЦ (За замовчуванням)
        $msgStatus = $this->request->getParam('success', '');
        if ($msgStatus === 'created') $success = "Нову піцу успішно додано до каталогу!";
        if ($msgStatus === 'updated') $success = "Дані про піцу успішно оновлено!";
        if ($msgStatus === 'deleted') $success = "Піцу видалено з каталогу.";

        try {
            $stmt = $db->query("SELECT * FROM pizzas ORDER BY id DESC");
            $pizzas = $stmt->fetchAll();
        } catch (PDOException $e) {
            $pizzas = [];
            $error = "Помилка отримання даних: " . $e->getMessage();
        }

        $this->view->renderPage('recipe/list', ['pizzas' => $pizzas, 'error' => $error, 'success' => $success], 'Каталог піц');
    }
}
