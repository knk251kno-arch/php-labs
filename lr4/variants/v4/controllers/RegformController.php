<?php
class RegformController extends Controller 
{
    public function execute(): void 
    {
        $errors = [];
        $formData = [
            'lastname' => '',
            'firstname' => '',
            'middlename' => '',
            'toppings' => []
        ];

        if ($this->request->getMethod() === 'POST') {
            $formData['lastname'] = trim($this->request->getParam('lastname', ''));
            $formData['firstname'] = trim($this->request->getParam('firstname', ''));
            $formData['middlename'] = trim($this->request->getParam('middlename', ''));
            $formData['toppings'] = $this->request->getParam('toppings', []);

            // Валідація ПІБ
            if ($formData['lastname'] === '') {
                $errors[] = "Поле 'Прізвище' є обов'язковим.";
            }
            if ($formData['firstname'] === '') {
                $errors[] = "Поле 'Ім'я' є обов'язковим.";
            }
            if ($formData['middlename'] === '') {
                $errors[] = "Поле 'По-батькові' є обов'язковим.";
            }

            // Валідація кількості начинок
            if (count($formData['toppings']) > 2) {
                $errors[] = "Оберіть не більше 2 начинок.";
            }

            // Якщо помилок немає, показуємо сторінку успіху
            if (empty($errors)) {
                $this->view->renderPage('regform/done', ['user' => $formData], 'Реєстрація успішна');
                return;
            }
        }

        // Якщо метод GET або є помилки валідації — виводимо форму
        $this->view->renderPage('regform/form', [
            'errors' => $errors,
            'formData' => $formData
        ], 'Реєстрація клієнта');
    }
}
