<?php
require_once 'SparePart.php';

class MesinPart extends SparePart {
    public function getJenis() {
        return 'Mesin';
    }

    public function getKategori() {
        return 'Mechanical';
    }
}

class ElektronikPart extends SparePart {
    public function getJenis() {
        return 'Elektronik';
    }

    public function getKategori() {
        return 'Electrical';
    }
}

class HidrolikPart extends SparePart {
    public function getJenis() {
        return 'Hidrolik';
    }

    public function getKategori() {
        return 'Hydraulic';
    }
}

class PelumasPart extends SparePart {
    public function getJenis() {
        return 'Pelumas';
    }

    public function getKategori() {
        return 'Lubricant';
    }
}

class LainnyaPart extends SparePart {
    public function getJenis() {
        return 'Lainnya';
    }

    public function getKategori() {
        return 'Others';
    }
}
?>