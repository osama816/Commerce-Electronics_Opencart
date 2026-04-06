<?php
class ControllerExtensionModuleStoreMessage extends Controller {
	public function index($setting) {
		$this->load->language('extension/module/store_message');

		// Only load if module is enabled
		if ($this->config->get('module_store_message_status')) {
			
			$data['message_text'] = html_entity_decode($this->config->get('module_store_message_text'), ENT_QUOTES, 'UTF-8');
			$data['message_color'] = $this->config->get('module_store_message_color');

			return $this->load->view('extension/module/store_message', $data);
		}
	}
}
