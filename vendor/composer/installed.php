<?php return array(
    'root' => array(
        'pretty_version' => '1.0.0+no-version-set',
        'version' => '1.0.0.0',
        'type' => 'library',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'reference' => NULL,
        'name' => '__root__',
        'dev' => true,
    ),
    'versions' => array(
        '__root__' => array(
            'pretty_version' => '1.0.0+no-version-set',
            'version' => '1.0.0.0',
            'type' => 'library',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'reference' => NULL,
            'dev_requirement' => false,
        ),
        'envms/fluentpdo' => array(
            'pretty_version' => 'v2.2.4',
            'version' => '2.2.4.0',
            'type' => 'library',
            'install_path' => __DIR__ . '/../envms/fluentpdo',
            'aliases' => array(),
            'reference' => '1985e0e8406a56140f387bc9bec786b419cbeccc',
            'dev_requirement' => false,
        ),
        'lichtner/fluentpdo' => array(
            'pretty_version' => 'dev-master',
            'version' => 'dev-master',
            'type' => 'library',
            'install_path' => __DIR__ . '/../lichtner/fluentpdo',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'reference' => '1985e0e8406a56140f387bc9bec786b419cbeccc',
            'dev_requirement' => false,
        ),
    ),
);
