<?php
declare(strict_types=1);
final class HomeController
{
    public function __construct(private array $pageData) {}
    public function index(): void { render('home', ['pageData' => $this->pageData]); }
    public function about(): void { render('about', ['pageData' => $this->pageData]); }
}
