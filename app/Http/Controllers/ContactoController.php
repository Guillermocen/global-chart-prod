<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

use App\Mail\CorreoContacto;
use App\Mail\RegistroEmpresa;

class ContactoController extends Controller
{
	public function __invoke(Request $request) {
	

		['formType' => $reqFormType, 'language' => $reqLanguage] = $this->getFormTypeAndLanguage($request->path());
		$formData = $request->except('_token','g-recaptcha-response');
		$g_token = $request->input('g-recaptcha-response');

		$formFieldNames = $this->formFieldNames($reqFormType);
		$gTokenIsOk = $this->verifyingTokenInGoogle($g_token);

		if ($gTokenIsOk) {
			// EN CASO DE EXITO
			if ($reqFormType == 'contacto') {
				Mail::to($this->companyEmail())->send(new CorreoContacto($formFieldNames, $formData));
			} else {
				Mail::to($this->companyEmail())->send(new RegistroEmpresa($formFieldNames, $formData));
			}

			$messageContent = $this->successResponseByLanguage($reqFormType, $reqLanguage);

			return $this->alertMessageResponse('success', $messageContent);
		}

		$messageContent = $this->errorResponseByLanguage($reqLanguage);

		// EN CASO DE PROBLEMAS CON EL TOKEN
		return $this->alertMessageResponse('error', $messageContent);
	}

	private function companyEmail(): string
	{
		return env('MAIL_TO_ADDRESS');
	}

	// retorna los nombres de los campos de los formularios para el email
	private function formFieldNames(string $formType): array
	{
		$formFieldNames = [
            'contacto' => [
				'1 NOMBRE:',
				'2 EMAIL:',
				'3 ASUNTO:',
				'4 MENSAJE:'
			],
            'registro' => [
                '1 COMPANY NAME:',
                '1.1 FORMER NAME:',
                '3 TYPE OF BUSINESS:',
                '4 PRODUCT LINES:',
                '5 BRANDS:',
                '6 ADDRESS:',
                '7 CITY, STATE, ZIP:',
                '8 COUNTRY:',
                '9 TELEPHONE NUMBER:',
                '10 FAX NUMBER:',
                '11 WEBSITE:',
                '12 EMAIL-1:',
                '13 EMAIL-2',
                '14 CONTACT PERSON:',
                '15 DIRECT TELEPHONE NUMBER:',
                '16 REGISTRATION REQUESTED BY:',
                '17 DUN & BRADSRTREET NUMBER:',
            ]
        ];

		return $formFieldNames[$formType];
	}

	private function getFormTypeAndLanguage(string $requestPath): array
	{
		return match($requestPath) {
			'contact.es' => ['formType' => 'contacto', 'language' => 'es'],
			'contact' => ['formType' => 'contacto', 'language' => 'en'],
			'contact.ru' => ['formType' => 'contacto', 'language' => 'ru'],
			'contact.zh' => ['formType' => 'contacto', 'language' => 'zh'],

			'company-register.es' => ['formType' => 'registro', 'language' => 'es'],
			'company-register' => ['formType' => 'registro', 'language' => 'en'],
			'company-register.ru' => ['formType' => 'registro', 'language' => 'ru'],
			'company-register.zh' => ['formType' => 'registro', 'language' => 'zh'],
		};
	}

	private function verifyingTokenInGoogle($g_token = null): bool
	{
		$response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
				'secret' => env('NOCAPTCHA_SECRET'),
				'response' => $g_token
		]);

		return $response->object()->success;
	}

	// envía mensaje de error en idioma del request
	private function errorResponseByLanguage(string $language = 'es'): array
	{
        return match($language) {
            'es' => [ // español
                'textMessage' => 'Tuvimos un problema con la verificación, por favor, envíenos la información nuevamente.',
                'textBtn' => 'Cerrar',
                'returnUrl' => '/contact.es'
            ],
            'en' => [ // ingles
                'textMessage' => 'We had a problem with verification, please send us the information again.',
                'textBtn' => 'Close',
                'returnUrl' => '/contact'
             ],
            'ru' => [ // ruso
                'textMessage' => 'У нас возникла проблема с проверкой, пожалуйста, отправьте нам информацию еще раз.',
                'textBtn' => 'близко',
                'returnUrl' => '/contact.ru'
            ],
            'zh' => [ // chino
                'textMessage' => '我们验证时遇到问题，请重新发送信息给我们.',
                'textBtn' => '关',
                'returnUrl' => '/contact.zh'
            ]
		};
	}

    private function successResponseByLanguage(string $formType = 'contacto', string $language = 'es'): array
	{
        $message = [
            'contacto' => [
                'es' => 'Su mensaje ha sido enviado exitosamente, pronto estaremos en contacto.',
                'en' => 'Your message has been sent successfully, we will soon be in touch.',
                'ru' => 'Ваше сообщение успешно отправлено, мы скоро свяжемся.',
                'zh' => '您的消息已成功发送，我们会尽快与您联系。',
            ],
            'registro' => [
                'es' => 'Su registro ha sido enviado exitosamente, pronto estaremos en contacto.',
                'en' => 'Your registration has been sent successfully, we will be in touch soon.',
                'ru' => 'Ваша регистрация была успешно отправлена, мы скоро свяжемся с вами.',
                'zh' => '您的注册已成功发送，我们会尽快与您联系。'
            ]
        ];

        return match($language) {
			'es' => [ // español
				'textMessage' => $message[$formType][$language],
				'textBtn' => 'Cerrar',
				'returnUrl' => '/contact.es'
			],
			'en' => [ // ingles
				'textMessage' => $message[$formType][$language],
				'textBtn' => 'Close',
				'returnUrl' => '/contact'
				],
			'ru' =>[ // ruso
				'textMessage' => $message[$formType][$language],
				'textBtn' => 'близко',
				'returnUrl' => '/contact.ru'
			],
			'zh' =>[ // chino
				'textMessage' => $message[$formType][$language],
				'textBtn' => '关',
				'returnUrl' => '/contact.zh'
			]
		};
	}

	private function alertMessageResponse(string $alertType = 'success', array $messageContent): object
	{
		alert(message: $messageContent['textMessage'], type: $alertType)->showConfirmButton($messageContent['textBtn']);

        return redirect($messageContent['returnUrl']);
    }
}
