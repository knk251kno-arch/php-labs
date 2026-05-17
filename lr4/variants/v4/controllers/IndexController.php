<?php
class IndexController extends Controller 
{
    public function execute(): void 
    {
        $this->view->renderPage('index/main', [], 'Головна');
    }
}
