<?php
/**
 * Клас Athlete — модель спортсмена
 *
 * Використовується у всіх завданнях ЛР3.
 */

class Athlete
{
    private static int $nextId = 1;

    public int $id;
    public ?int $parentId = null;
    public string $name;
    public string $sport;
    public int $rating;

    /**
     * Конструктор — задає початкові значення властивостей
     */
    public function __construct(string $name = '', string $sport = '', int $rating = 0)
    {
        $this->id = self::$nextId++;
        $this->name = $name;
        $this->sport = $sport;
        $this->rating = $rating;
    }

    /**
     * Виводить інформацію про спортсмена
     */
    public function getInfo(): string
    {
        return "Спортсмен: {$this->name}, Вид спорту: {$this->sport}, Рейтинг: {$this->rating}";
    }

    /**
     * При клонуванні — кастомізація копії згідно з Варіантом 4
     */
    public function __clone(): void
    {
        $this->parentId = $this->id;    // Зберігаємо id батька
        $this->id = self::$nextId++;      // Новий id для клону
        $this->name = 'Спортсмен';        // Скидаємо ім'я за замовчуванням
        $this->sport = '';                // Скидаємо спорт за замовчуванням
        $this->rating = 0;                // Скидаємо рейтинг за замовчуванням
    }
}
