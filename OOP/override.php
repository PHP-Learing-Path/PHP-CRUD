<?php
class Animal
{
 protected $name;
 public function __construct($name)
 {
 $this->name = $name;
 }
}
class Dog extends Animal
{
 private $color;
 public function __construct($name, $color)
 {
 parent::__construct($name);
 $this->color = $color;
 }
 public function profile()
 {
 echo "$this->name has $this->color color.";
 }
}
$bobby = new Dog("Bobby", "brown");
$bobby->profile();