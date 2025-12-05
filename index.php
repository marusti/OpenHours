<?php if(!defined('IS_CMS')) die();
 
/**
 * Plugin:   OpenHours
 * @author:  Marusti WebDesign info@marusti.com
 * @version: v1.1 2024-09-20
 * @license: GPL
 *
**/

class OpenHours extends Plugin {

 public $admin_lang;
  private $cms_lang;
 
  function getContent($value) {
 
    global $CMS_CONF;
		global $lang_openhours;
        $dir = PLUGIN_DIR_REL."OpenHours/";
        $lang_openhours = new Language($dir."sprachen/cms_language_".$CMS_CONF->get("cmslanguage").".txt");
        
        $tail = '<script src="'.URL_BASE.PLUGIN_DIR_NAME.'/OpenHours/js/scripts.js"></script>';

    $content = '<div class="openinghours">';    
			 if(($this->settings->get('titel_monday_show')  == "true")) {
$content .= '<div class="mon"><span>' . $lang_openhours->getLanguageHtml("monday") . '</span><span> ' . $this->settings->get('titel_monday') . ' - ';
if (!empty($this->settings->get('titel_monday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_monday_pauseStart') . ' ' . $this->settings->get('titel_monday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_monday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="mon"><span>' . $lang_openhours->getLanguageHtml("monday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }  
 if(($this->settings->get('titel_tuesday_show')  == "true")) {
$content .= '<div class="tue"><span>' . $lang_openhours->getLanguageHtml("tuesday") . '</span><span> ' . $this->settings->get('titel_tuesday') . ' - ';
if (!empty($this->settings->get('titel_tuesday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_tuesday_pauseStart') . ' ' . $this->settings->get('titel_tuesday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_tuesday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="tue"><span>' . $lang_openhours->getLanguageHtml("tuesday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }    
 if(($this->settings->get('titel_wednesday_show')  == "true")) {
$content .= '<div class="wed"><span>' . $lang_openhours->getLanguageHtml("wednesday") . '</span><span> ' . $this->settings->get('titel_wednesday') . ' - ';
if (!empty($this->settings->get('titel_wednesday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_wednesday_pauseStart') . ' ' . $this->settings->get('titel_wednesday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_wednesday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="wed"><span>' . $lang_openhours->getLanguageHtml("wednesday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }     
 if(($this->settings->get('titel_thursday_show')  == "true")) {
$content .= '<div class="thu"><span>' . $lang_openhours->getLanguageHtml("thursday") . '</span><span> ' . $this->settings->get('titel_thursday') . ' - ';
if (!empty($this->settings->get('titel_thursday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_thursday_pauseStart') . ' ' . $this->settings->get('titel_thursday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_thursday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="thu"><span>' . $lang_openhours->getLanguageHtml("thursday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }   
 if(($this->settings->get('titel_friday_show')  == "true")) {
$content .= '<div class="fri"><span>' . $lang_openhours->getLanguageHtml("friday") . '</span><span> ' . $this->settings->get('titel_friday') . ' - ';
if (!empty($this->settings->get('titel_friday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_friday_pauseStart') . ' ' . $this->settings->get('titel_friday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_friday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="fri"><span>' . $lang_openhours->getLanguageHtml("friday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }   
 if(($this->settings->get('titel_saturday_show')  == "true")) {
$content .= '<div class="sat"><span>' . $lang_openhours->getLanguageHtml("saturday") . '</span><span> ' . $this->settings->get('titel_saturday') . ' - ';
if (!empty($this->settings->get('titel_saturday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_saturday_pauseStart') . ' ' . $this->settings->get('titel_saturday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_saturday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="sat"><span>' . $lang_openhours->getLanguageHtml("saturday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }    
 if(($this->settings->get('titel_sunday_show')  == "true")) {
$content .= '<div class="sun"><span>' . $lang_openhours->getLanguageHtml("sunday") . '</span><span> ' . $this->settings->get('titel_sunday') . ' - ';
if (!empty($this->settings->get('titel_sunday_pauseStart'))) {
$content .= '' . $this->settings->get('titel_sunday_pauseStart') . ' ' . $this->settings->get('titel_sunday_pauseEnd') . ' - ';
}
$content .=' ' . $this->settings->get('titel_sunday_close') . '</span></div>';
} else {
 			if(($this->settings->get('titel_show_all')  == "true")) {
    	$content .= '<div class="sun"><span>' . $lang_openhours->getLanguageHtml("sunday") . '</span><span> ' . $lang_openhours->getLanguageHtml("closed") . '</span></div>';
 			} 			 			
    }
$content .='</div>';
 
global $syntax;
        $syntax->insert_in_tail($tail);
    return $content;
  }

     function getConfig() {
        $config = array();
        
        $config['titel_show_all_text']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_show_all_text"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_show_all'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_show_all")
        );

        # monday
        $config['titel_monday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_monday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_monday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_monday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_monday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
        # tuesday
        $config['titel_tuesday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_tuesday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_tuesday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_tuesday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_tuesday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_tuesday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_tuesday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
        # wednesday
        $config['titel_wednesday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_wednesday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_wednesday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_wednesday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_wednesday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_wednesday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_wednesday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
        # thursday
        $config['titel_thursday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_thursday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_thursday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_thursday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_thursday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_thursday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_thursday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
        # friday
        $config['titel_friday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_friday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_friday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_friday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_friday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_friday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_friday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
		  # saturday
        $config['titel_saturday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_saturday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_saturday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_monday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_saturday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_saturday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_saturday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_saturday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
        # sunday
        $config['titel_sunday']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_sunday_close']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_close"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_sunday_pauseStart']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseStart"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_sunday_pauseEnd']  = array(
            "type" => "text",
            "description" => $this->admin_lang->getLanguageValue("config_input_sunday_pauseEnd"),
            "maxlength" => "5",
            'size' => '10'
        );
        $config['titel_sunday_show'] = array(
            "type" => "checkbox",
            "description" => $this->admin_lang->getLanguageValue("config_titel_contact_show")
        );
        $config['--template~~'] = ''
         .'<div class="card mb">'
        .'<div class="flex mb">'
         .'<div>'.$this->admin_lang->getLanguageValue("config_show_all_text").'</div>'
                    .'<div>{titel_show_all_checkbox}</div></div>'
                 			.'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-bold">'.$this->admin_lang->getLanguageValue("config_weekday").'</div>'
                        .'<div class="mo-nowrap mo-bold">'.$this->admin_lang->getLanguageValue("config_open_text").'</div>'
                        .'<div class="mo-nowrap mo-bold">'.$this->admin_lang->getLanguageValue("config_pauseStart_text").'</div>'
                        .'<div class="mo-nowrap mo-bold">'.$this->admin_lang->getLanguageValue("config_pauseEnd_text").'</div>'
                        .'<div class="mo-nowrap mo-bold">'.$this->admin_lang->getLanguageValue("config_close_text").'</div>'
                        .'<div class="mo-nowrap mo-bold mo-align-center">'.$this->admin_lang->getLanguageValue("config_titel_show").'</div>'
                        .'</div>'
                .'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_monday_description}</div>'
                        .'<div class="mo-padding-top">{titel_monday_text}</div>'
                        .'<div class="mo-padding-top">{titel_monday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_monday_pauseEnd_text}</div>'
                        .'<div class="mo-padding-top">{titel_monday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_monday_show_checkbox}</div>'
                        .'</div>'
.'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_tuesday_description}</div>'
                        .'<div class="mo-padding-top">{titel_tuesday_text}</div>'
                        .'<div class="mo-padding-top">{titel_tuesday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_tuesday_pauseEnd_text}</div>'
                        .'<div class="mo-padding-top">{titel_tuesday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_tuesday_show_checkbox}</div>'
                        .'</div>'
             .'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_wednesday_description}</div>'
                        .'<div class="mo-padding-top">{titel_wednesday_text}</div>'
                        .'<div class="mo-padding-top">{titel_wednesday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_wednesday_pauseEnd_text}</div>'
                        .'<div class="mo-padding-top">{titel_wednesday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_wednesday_show_checkbox}</div>'
                        .'</div>'
            .'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_thursday_description}'.'</div>'
                        .'<div class="mo-padding-top">{titel_thursday_text}</div>'
                        .'<div class="mo-padding-top">{titel_thursday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_thursday_pauseEnd_text}</div>'
                        .'<div class="mo-padding-top">{titel_thursday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_thursday_show_checkbox}</div>'
                        .'</div>'
.'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_friday_description}</div>'
                        .'<div class="mo-padding-top">{titel_friday_text}</div>'
                        .'<div class="mo-padding-top">{titel_friday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_friday_pauseEnd_text}</div>'
								.'<div class="mo-padding-top">{titel_friday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_friday_show_checkbox}</div>'
                        .'</div>'
             .'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_saturday_description}</div>'
                        .'<div class="mo-padding-top">{titel_saturday_text}</div>'
                        .'<div class="mo-padding-top">{titel_saturday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_saturday_pauseEnd_text}</div>'
                        .'<div class="mo-padding-top">{titel_saturday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_saturday_show_checkbox}</div>'
                        .'</div>'
             .'<div class="flex mb">'
                        .'<div class="mo-nowrap mo-padding-top">{titel_sunday_description}</div>'
                        .'<div class="mo-padding-top">{titel_sunday_text}</div>'
                        .'<div class="mo-padding-top">{titel_sunday_pauseStart_text}</div>'
                        .'<div class="mo-padding-top">{titel_sunday_pauseEnd_text}</div>'
                        .'<div class="mo-padding-top">{titel_sunday_close_text}</div>'
                        .'<div class="mo-align-center mo-padding-top">{titel_sunday_show_checkbox}</div>'
                        .'</div>';
        return $config;
    } // function getConfig  
 
  function getInfo() {
        global $ADMIN_CONF;        
        $this->admin_lang = new Language(PLUGIN_DIR_REL . 'OpenHours/sprachen/admin_language_' . $ADMIN_CONF->get('language') . '.txt');
 
    $info = array(
      // plugin name and version
      '<b>OpenHours</b> 1.1',
      // moziloCMS version
      '2.0 / 3.x',
      // short description, only <span> and <br /> are allowed
      $this->admin_lang->getLanguageValue('description'), 
      // author
      'Marusti WebDesign',
      // documentation url
      'https://www.marusti.com',
      // plugin tag for select box when editing a page, can be emtpy
      array(
        '{OpenHours}' => $this->admin_lang->getLanguageValue('placeholder'),
      )
    ); 
    return $info;
  }
} 
?>