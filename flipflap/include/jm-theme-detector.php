<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
if (!class_exists('JM_ThemeDetector')) {
  class JM_ThemeDetector {
    private $theme;
    private $rawTheme;
    private $debugInfo = array();
    public function __construct() {
      $this->detect();
    }
    public function detect() {
      if (!function_exists('userprefs_get_param')) {
        $this->theme = 'clear';
        $this->rawTheme = 'clear';
        $this->debugInfo = array(
            'detection_method'  => 'fallback',
            'admin_theme_value' => 'clear',
            'raw_value'         => null,
            'is_roma'           => false,
            'is_clear'          => true,
            'normalized'        => 'fallback → clear',
        );
        return $this->theme;
      }
      $this->rawTheme = userprefs_get_param('admin_theme', 'clear');
      $this->theme = ($this->rawTheme === 'roma') ? 'dark' : 'clear';
      $this->debugInfo = array(
          'detection_method'  => 'userprefs_get_param',
          'admin_theme_value' => $this->rawTheme,
          'raw_value'         => $this->rawTheme,
          'is_roma'           => ($this->rawTheme === 'roma'),
          'is_clear'          => ($this->rawTheme === 'clear'),
          'normalized'        => $this->rawTheme . ' → ' . $this->theme,
      );
      return $this->theme;
    }
    public function getTheme() {
      return $this->theme;
    }
    public function isDark() {
      return $this->theme === 'dark';
    }
    public function isClear() {
      return $this->theme === 'clear';
    }
    public function getDebugInfo() {
      return array_merge($this->debugInfo, array(
          'theme_final' => $this->theme,
      ));
    }
    public function injectThemeAttribute($template, $extraAttr = null) {
      $extra = $extraAttr
          ? sprintf(
            "\n    document.documentElement.setAttribute(\"%s\",s);\n    document.body.setAttribute(\"%s\",s);",
            $extraAttr, $extraAttr
          )
          : '';
      $jsCode = sprintf(
        '<script>
(function(){
var s="%s";
function applyTheme(){
    document.documentElement.setAttribute("data-theme",s);
    document.body.setAttribute("data-theme",s);%s
}
if(document.body){
    applyTheme();
}else{
    document.addEventListener("DOMContentLoaded",applyTheme);
}
})();
</script>',
        $this->theme,
        $extra
      );
      $template->append('head_elements', $jsCode);
    }
    public function getOppositeScheme() {
      return ($this->theme === 'clear') ? 'dark' : 'clear';
    }
    public function exportForJS() {
      return array(
          'theme'   => $this->theme,
          'isDark'  => $this->isDark(),
          'isClear' => $this->isClear(),
      );
    }
    public static function quickDetect() {
      $detector = new self();
      return $detector->getTheme();
    }
  }
} 
if (!function_exists('jm_admin_theme')) {
  function jm_admin_theme() {
    if (class_exists('JM_ThemeDetector')) {
      return JM_ThemeDetector::quickDetect();
    }
    if (!function_exists('userprefs_get_param')) {
      return 'clear';
    }
    return (userprefs_get_param('admin_theme', 'clear') === 'roma') ? 'dark' : 'clear';
  }
}
