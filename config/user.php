<?php
class User {
    public $firstname;
    public $lastname;
    public $phone;
    public $address;

    public function __construct($fn, $ln, $ph, $ad) {
        $this->firstname = $fn;
        $this->lastname = $ln;
        $this->phone = $ph;
        $this->address = $ad;
    }

    public function tampilkan() {
        return "
        <p>Hi, my name is <b>$this->firstname $this->lastname</b></p>
        <p>Phone Number: $this->phone</p>
        <p>Address: $this->address</p>
        ";
    }
}