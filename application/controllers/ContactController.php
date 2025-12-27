<?php

class ContactController extends Stonework_Mvc_Controller {
	
	public function index() {
		$form = new Stonework_Form(array(
			'method' => 'post',
			'action' => '/contact/index'
		));
		
		// Name
		$form->addElement(new Stonework_Form_Element_Text('username', array(
			'required' => true,
			'label' => 'Name',
		)));
		
		// Email
		$form->addElement(new Stonework_Form_Element_Text('email', array(
			'required' => true,
			'label' => 'Email'
		)));
		
		// Subject
		$form->addElement(new Stonework_Form_Element_Select('subject', array(
			'label' => 'Subject',
			'options' => a('Request Quote', 'Testimonial', 'General')
		)));

		// Message
		$form->addElement(new Stonework_Form_Element_TextArea('message', array(
			'label' => 'Message'
		)));
		
		// Carbon-Copy
		$form->addElement(new Stonework_Form_Element_CheckBox('carboncopy', array(
			'label' => 'Send a copy of this email to yourself?'
		)));
		
		// Submit
		$form->addElement(new Stonework_Form_Element_Submit());
		
		//$this->view->form = $form;
		$this->view->form = $form;
		
		//$this->view->errors = array();
		$this->view->errors = array();
		
		if (isset($_POST) && count($_POST) > 0) {
			if ($form->validate()) {

				$body = partial('contact', $form->getValues());

				$emailMessage = new Stonework_Mail_Message();
				$emailMessage->host = Stonework_Configuration::instance()->smtp['host'];
				$emailMessage->port = Stonework_Configuration::instance()->smtp['port'];
				$emailMessage->smtpUsername = Stonework_Configuration::instance()->smtp['username'];
				$emailMessage->smtpPassword = Stonework_Configuration::instance()->smtp['password'];
				$emailMessage->from = Stonework_Configuration::instance()->smtp['sender'];
				$emailMessage->to = Stonework_Configuration::instance()->site_email_address;
				$emailMessage->subject = Stonework_Configuration::instance()->smtp['default_subject'];
				$emailMessage->body = $body;
				$emailMessage->send();
				
				$this->redirect('/contact/thankyou');
			} else {
				$this->view->errors = $form->errors;
			}
			
		}
		
	}
	
}