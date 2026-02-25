<?php 
    add_action( 'customize_register', 'site_contact_settings' );
    
    function site_contact_settings( $wp_customize ) {
        $wp_customize->add_section( 'contact_setting' , array(
            'title'      => 'Contacts',
            'priority'   => 10,
        ) );
        // Phone
        $wp_customize->add_setting( 'telephone' , array('default'=> '00 000 00 000', 'transport'   => 'refresh', ) );
        $wp_customize->add_control( 'telephone', array('label' => 'Numéro de téléphone', 'section' => 'contact_setting', 'settings'   => 'telephone',) );
        
        $wp_customize->add_setting( 'phone_link' , array( 'default'     => '+320000000000', 'transport'   => 'refresh',) );
        $wp_customize->add_control( 'phone_link', array( 'label'        => 'Lien href "tel:"', 'section'    => 'contact_setting', 'settings'   => 'phone_link',) );

        // Mail
        $wp_customize->add_setting( 'email' , array(
            'default'     => '',
            'transport'   => 'refresh',
        ) );

        $wp_customize->add_control( 'email', array(
            'label'        => 'Adresse email',
            'section'    => 'contact_setting',
            'settings'   => 'email',
        ) );

        // Social media
        $wp_customize->add_setting( 'facebook-page' , array(
            'default'     => '',
            'transport'   => 'refresh',
        ) );

        $wp_customize->add_control( 'facebook-page', array(
            'label'        => 'Lien de la page facebook',
            'section'    => 'contact_setting',
            'settings'   => 'facebook-page',
        ) );

        $wp_customize->add_setting( 'linked-in' , array(
            'default'     => '',
            'transport'   => 'refresh',
        ) );

        $wp_customize->add_control( 'linked-in', array(
            'label'        => 'Lien de la page LinkedIn',
            'section'    => 'contact_setting',
            'settings'   => 'linked-in',
        ) );

        $wp_customize->add_setting( 'youtube' , array(
            'default'     => '',
            'transport'   => 'refresh',
        ) );

        $wp_customize->add_control( 'youtube', array(
            'label'        => 'Chaîne Youtube',
            'section'    => 'contact_setting',
            'settings'   => 'youtube',
        ) );
    }