<?php
class Student {
    private $students = [];
    private $fileManager;

    public function __construct($studentsFile) {
        $this->fileManager = new FileManager($studentsFile);
        $this->students = $this->fileManager->read();
    }

    public function getAll() {
        return $this->students;
    }

    public function getById($id) {
        foreach ($this->students as $student) {
            if ($student['id'] == $id) return $student;
        }
        return null;
    }

    public function add($data) {
        $data['id'] = $this->generateId();
        $this->students[] = $data;
        $this->fileManager->write($this->students);
    }

    public function update($id, $data) {
        foreach ($this->students as &$student) {
            if ($student['id'] == $id) {
                $student = array_merge($student, $data);
                $this->fileManager->write($this->students);
                return true;
            }
        }
        return false;
    }

    public function delete($id) {
        foreach ($this->students as $key => $student) {
            if ($student['id'] == $id) {
                array_splice($this->students, $key, 1);
                $this->fileManager->write($this->students);
                return true;
            }
        }
        return false;
    }

    private function generateId() {
        $maxId = 0;
        foreach ($this->students as $student) {
            if ($student['id'] > $maxId) $maxId = $student['id'];
        }
        return $maxId + 1;
    }
}
?>
