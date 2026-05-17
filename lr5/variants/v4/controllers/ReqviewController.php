<?php
class ReqviewController extends Controller 
{
    public function execute(): void 
    {
        $data = [
            'method' => $this->request->getMethod(),
            'getParams' => $this->request->getAllGet(),
            'postParams' => $this->request->getAllPost()
        ];
        
        $this->view->renderPage('reqview/showrequest', $data, 'Перегляд параметрів');
    }
}
