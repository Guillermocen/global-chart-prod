<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AcercaController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        $language = $this->language($request->path());
        $routeType = $this->routeType($request->path());
        $managers = $this->managerInfo(requestPath: $request->path());

        return view(
            $this->viewByUrl(routeType: $routeType, language: $language),
            compact('managers','language')
        );
    }

    public function show(Request $request, string $managerName)
    {
        $language = $this->language($request->path());
        $routeType = $this->routeType($request->path());
        $manager = $this->managerInfo(requestPath: $request->path(), managerName: $managerName);
        
        return view(
            $this->viewByUrl(routeType: $routeType, language: $language),
            compact('manager', 'language')
        );
    }

    private function language(string $requestPath): string
    {
        $segments = explode('/',$requestPath);

        return match($segments[0]) {
            'about-global.es' => 'ES',
            'about-global' => 'EN',
            'about-global.ru' => 'RU',
            'about-global.cn' => 'CN'
        };
    }

    private function routeType(string $requestPath): string
    {
        $segments = explode('/',$requestPath);

        return match(count($segments)) {
            1 => 'listar',
            2 => 'show'
        };
    }


    private function viewByUrl(string $routeType = 'listar', string $language = 'ES'): string
    {
        return match(true) {
            (($routeType == 'listar') && ($language == 'ES')) => '1_es.acercaDe.listar',
            (($routeType == 'listar') && ($language == 'EN')) => '2_en.acercaDe.listar',
            (($routeType == 'listar') && ($language == 'RU')) => '3_ru.acercaDe.listar',
            (($routeType == 'listar') && ($language == 'CN')) => '4_cn.acercaDe.listar',

            (($routeType == 'show') && ($language == 'ES')) => '1_es.acercaDe.show',
            (($routeType == 'show') && ($language == 'EN')) => '2_en.acercaDe.show',
            (($routeType == 'show') && ($language == 'RU')) => '3_ru.acercaDe.show',
            (($routeType == 'show') && ($language == 'CN')) => '4_cn.acercaDe.show'
        };
    }

    private function managerInfo(string $requestPath, ?string $managerName = null): array
    {  
        $urlSegments = explode('/',$requestPath);
        $urlSegment = $urlSegments[0];

        $managers = [
            'general-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'VICTOR PADRÓN',
                'url' => $urlSegment . '/general-manager',
                'comment' => 'Gerente General',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente General',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'General Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente General',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente General',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
                
            ],
            'legal-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'EMILITT ORDAZ',
                'url' => $urlSegment . '/legal-manager',
                'comment' => 'Gerente de Legal',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Legal',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        ',
                    ],
                    'EN' => [
                        'managementName' => 'Legal Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        ',
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Legal',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        ',
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Legal',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        ',
                    ]
                ]
                
            ],
            'reservoir-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'GUSTAVO GÓMEZ',
                'url' => $urlSegment . '/reservoir-manager',
                'comment' => 'Gerente de Yacimiento', 
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Yacimiento',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Reservoir Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Yacimiento',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Yacimiento',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
                
            ],
            'finance-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'NÉLIDA PARRA',
                'url' => $urlSegment . '/finance-manager',
                'comment' => 'Gerente de Finanzas', 
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Finanzas',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Finance Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Finanzas',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Finanzas',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
                
            ],
            'procurement-and-contracting-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'LAINEL VIDAL',
                'url' => $urlSegment . '/procurement-and-contracting-manager',
                'comment' => 'Gerente de Procura y Contrataciones', 
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Procura y Contrataciones',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Procurement and Contracting Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Procura y Contrataciones',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Procura y Contrataciones',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'cost-estimation-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'LUIS MARVAL',
                'url' => $urlSegment . '/cost-estimation-manager',
                'comment' => 'Gerente de Estimación de Costos',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Estimación de Costos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Cost Estimation Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Estimación de Costos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Estimación de Costos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'infrastructure-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'LUIS RODRÍGUEZ',
                'url' => $urlSegment . '/infrastructure-manager',
                'comment' => 'Gerente de Infraestructura',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Infraestructura',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Infrastructure Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Infraestructura',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Infraestructura',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'operational-logistics-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'LEONEL ALFARO',
                'url' => $urlSegment . '/operational-logistics-manager',
                'comment' => 'Gerente de Losgística Operacional', 
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Losgística Operacional',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Operational Logistics Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Losgística Operacional',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Losgística Operacional',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'planning-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'VICTOR ALVARADO',
                'url' => $urlSegment . '/planning-manager',
                'comment' => 'Gerente de Planificación',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Planificación',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Planning Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Planificación',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Planificación',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'human-resources-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'CARLOS BOYER',
                'url' => $urlSegment . '/human-resources-manager',
                'comment' => 'Gerente de Recursos Humanos', 
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Recursos Humanos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Human Resources Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Recursos Humanos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Recursos Humanos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'comprehensive-security-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'FELIX MANRIQUE',
                'url' => $urlSegment . '/comprehensive-security-manager',
                'comment' => 'Gerente de Seguridad Integral',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Seguridad Integral',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Comprehensive Security Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Seguridad Integral',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Seguridad Integral',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'well-services-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'OSWALDO MEDINA',
                'url' => $urlSegment . '/well-services-manager',
                'comment' => 'Gerente de Servicios a Pozos',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de Servicios a Pozos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'Well Services Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de Servicios a Pozos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de Servicios a Pozos',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
            'siho-manager' => [
                'cardImage' => 'images/card-image.jpg',
                'bioImage' => 'images/bio-image.jpg',
                'name' => 'YURIMAR CEDEÑO',
                'url' => $urlSegment . '/siho-manager',
                'comment' => 'Gerente de SIHO',
                'language' => [
                    'ES' => [
                        'managementName' => 'Gerente de SIHO',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'EN' => [
                        'managementName' => 'SIHO Manager',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'RU' => [
                        'managementName' => 'Gerente de SIHO',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ],
                    'CN' => [
                        'managementName' => 'Gerente de SIHO',
                        'review' => '
                            Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Veniam, quod aliquam fugiat placeat totam debitis dolorum 
                        '
                    ]
                ]
            ],
        ];

        return is_null($managerName) 
            ? $managers
            : $managers[$managerName]
        ;
    }


}
