<?php
class Kalkulator {
    private $angka1;
    private $angka2;

    // Setter
    public function setAngka1($angka1) {
        $this->angka1 = $angka1;
    }

    public function setAngka2($angka2) {
        $this->angka2 = $angka2;
    }

    // Getter
    public function getAngka1() {
        return $this->angka1;
    }

    public function getAngka2() {
        return $this->angka2;
    }

    // Operasi
    public function tambah() {
        return $this->angka1 + $this->angka2;
    }

    public function kurang() {
        return $this->angka1 - $this->angka2;
    }

    public function kali() {
        return $this->angka1 * $this->angka2;
    }

    public function bagi() {
        if ($this->angka2 == 0) {
            return "Tidak bisa dibagi 0";
        }
        return $this->angka1 / $this->angka2;
    }
}
?>