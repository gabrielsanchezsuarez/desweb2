<?php
require_once __DIR__.'/db.php';

class Student {

  public static function all() {
    $pdo = getPDO();
    return $pdo->query('SELECT * FROM students')->fetchAll(PDO::FETCH_ASSOC);
  }

  public static function find($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public static function create($name, $grade) {
    self::validate($name, $grade);
    $status = self::calculateStatus($grade);

    $pdo = getPDO();
    $stmt = $pdo->prepare('INSERT INTO students(name, grade, status) VALUES(?, ?, ?)');
    $stmt->execute([$name, $grade, $status]);
    return self::find($pdo->lastInsertId());
  }

  public static function update($id, $name, $grade) {
    self::validate($name, $grade);
    $status = self::calculateStatus($grade);

    $pdo = getPDO();
    $stmt = $pdo->prepare('UPDATE students SET name=?, grade=?, status=? WHERE id=?');
    $stmt->execute([$name, $grade, $status, $id]);
    return self::find($id);
  }

  public static function delete($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare('DELETE FROM students WHERE id=?');
    return $stmt->execute([$id]);
  }

  private static function validate($name, $grade) {
    if (trim($name) === '') {
      throw new InvalidArgumentException('El nombre no puede estar vacío');
    }
    if (!is_numeric($grade) || $grade < 0 || $grade > 5) {
      throw new InvalidArgumentException('La nota debe estar entre 0 y 5');
    }
  }

  private static function calculateStatus($grade) {
    return ($grade >= 3.0) ? "aprobado" : "reprobado";
  }
}
