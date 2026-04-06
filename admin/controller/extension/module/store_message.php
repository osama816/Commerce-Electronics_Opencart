<?php
class ControllerExtensionModuleStoreMessage extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/module/store_message');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('module_store_message', $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['message'])) {
			$data['error_message'] = $this->error['message'];
		} else {
			$data['error_message'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/module/store_message', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/module/store_message', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

		if (isset($this->request->post['module_store_message_status'])) {
			$data['module_store_message_status'] = $this->request->post['module_store_message_status'];
		} else {
			$data['module_store_message_status'] = $this->config->get('module_store_message_status');
		}

		if (isset($this->request->post['module_store_message_text'])) {
			$data['module_store_message_text'] = $this->request->post['module_store_message_text'];
		} else {
			$data['module_store_message_text'] = $this->config->get('module_store_message_text');
		}

		if (isset($this->request->post['module_store_message_color'])) {
			$data['module_store_message_color'] = $this->request->post['module_store_message_color'];
		} else {
			$data['module_store_message_color'] = $this->config->get('module_store_message_color');
		}
		
		// Color options for dropdown
		$data['colors'] = array(
			'red'    => $this->language->get('text_red'),
			'green'  => $this->language->get('text_green'),
			'blue'   => $this->language->get('text_blue'),
			'yellow' => $this->language->get('text_yellow'),
			'black'  => $this->language->get('text_black'),
			'white'  => $this->language->get('text_white')
		);

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/module/store_message', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/store_message')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['module_store_message_text']) < 3) || (utf8_strlen($this->request->post['module_store_message_text']) > 255)) {
			// Only require message text if module is enabled
			if ($this->request->post['module_store_message_status']) {
				$this->error['message'] = $this->language->get('error_message');
			}
		}

		return !$this->error;
	}
}
