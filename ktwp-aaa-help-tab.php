<?php
/*
Plugin Name: Kupietools AAA Help Tab
Description: Explains what th' heck all those bells and whistles are
Version: 1.0
Author: Michael Kupietz
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}


/* add section for this plugin to KupieTools admin area menu, if desired, otherwise remove this section ~/

add_action('admin_menu', function () {
    global $menu;
    $exists = false;
    
    if ($menu) {
        foreach($menu as $item) {
            if (isset($item[0]) && $item[0] === 'KupieTools') {
                $exists = true;
                break;
            }
        }
    }
    
    if (!$exists) {
        add_menu_page(
            'KupieTools Settings',
            'KupieTools',
            'manage_options',
            'kupietools',
            function() {
                echo '<div class="wrap"><h1>KupieTools</h1>';
                do_action('kupietools_sections');
                echo '</div>';
            },
            'dashicons-admin-tools'
        );
    }
});


// Register settings
    add_action('admin_init', function() {
        register_setting('ktwp_help_tab_options', 'ktwp_help_tab_checkbox_1');
        register_setting('ktwp_help_tab_options', 'ktwp_help_tab_checkbox_2');
        register_setting('ktwp_help_tab_options', 'ktwp_help_tab_text_area_1');
        register_setting('ktwp_help_tab_options', 'ktwp_help_tab_text_area_2');
    });
    

// Add THIS plugin's section
    add_action('kupietools_sections', function() {
        ?>
        <details class="card ktwpcache" style="max-width: 800px; padding: 20px; margin-top: 20px;" open="true">
            <summary style="font-weight:bold;"><!-- SETTINGS SECTION TITLE --></summary>
            <!-- SETTINGS SECTION DESCRIPTION OR INSTRUCTIONS GO HERE -->
            <form method="post" action="options.php">
                <?php
                settings_fields('ktwp_help_tab_options');
                ?>
                <div>
                    <p>
                        <label>
                            <input type="checkbox" name="ktwp_help_tab_checkbox_1" value="1" 
                                <?php checked(get_option('ktwp_help_tab_checkbox_1', '1'), '1'); // default checked 
?>> 
                            <strong>Checkbox_1 label</strong>
                        </label>
                    </p>
                    <p>
                        <label>
                            <input type="checkbox" name="ktwp_help_tab_checkbox_2" value="1"
                                <?php checked(get_option('ktwp_help_tab_checkbox_2', '0'), '1'); // default unchecked  
?>>
                            <strong>Checkbox_2 label</strong>
                        </label>
                    </p>
                    <p>
                        <label>
							<strong>Text area 1:</strong><br>
							<textarea rows="4" name="ktwp_help_tab_text_area_1" style="width: 100%; margin-top: 10px;"><?php echo esc_attr(get_option('ktwp_help_tab_text_area_1', "TEXT_AREA_1_DEFAULT_VALUE")); ?></textarea> 
                           
                        </label>
                    </p>
                   <p>
                        <label>
							<strong>Text area 2:</strong><br>
							<textarea rows="4" name="ktwp_help_tab_text_area_2" style="width: 100%; margin-top: 10px;"><?php echo esc_attr(get_option('ktwp_help_tab_text_area_2', "TEXT_AREA_2_DEFAULT_VALUE")); ?></textarea> 
                           
                        </label>
                    </p>
                  
                </div>
                <?php submit_button('Save Settings'); ?>
            </form>
        </details>
        <?php
    });
//}); 

$checkbox_1 = get_option('ktwp_help_tab_checkbox_1','1'); // default checked, if never set before 
$checkbox_2 = get_option('ktwp_help_tab_checkbox_2','0'); // default unchecked, if never set before 
// Each will return '1' if checked, '0' if unchecked
$text_area_1 = get_option('ktwp_help_tab_text_area_1',"TEXT_AREA_1_DEFAULT_VALUE");
$text_area_2 = get_option('ktwp_help_tab_text_area_2',"TEXT_AREA_2_DEFAULT_VALUE"); 
 
 /~ End Kupietools menu entry */


/* Create UI Tab if desired. Otherwise remove this section */

// Add the control panel HTML and required scripts/styles
function ktwp_help_tab_enqueue_assets() {
    wp_enqueue_style('ktwp_help_tab-styles', plugins_url('css/style.css', __FILE__));
    wp_enqueue_script('ktwp_help_tab-script', plugins_url('js/script.js', __FILE__), array('jquery'), '1.0', array('in_footer' => true,'strategy'  => 'defer'));
}
add_action('wp_enqueue_scripts', 'ktwp_help_tab_enqueue_assets');



/* if you want to display the panel in a wordpress page with a shortcode, this will let you. Remove this if not needed.
add_shortcode("SHORTCODE-HERE","ktwp_help_tab_plugin_content");
end shortcode */


//function to generate the plugin visual content
function ktwp_help_tab_plugin_content($args = [], $content = null /* you can remove these parameters if you're not using a shortcode */) {
/* you can remove this shortcode parameter block if you're not using a shortcode */
$args = shortcode_atts(
        [
            "shortcode-parameter-1" => "parameter-1-default-value",
            "shortcode-parameter-2" => "parameter-2-default-value"
			
        ],
        $args,
        "ktwp_help_tab_plugin_content"
    );
 /* end of shortcode parameter block */   
?>

            <div class="ktwp_help_tab-panel-content" style="font-size:11px";>
<p>For confused first-time visitors and other people still acclimating, here is a description of these little tabs to the left, as well as some other features of the site.</p>
              <p class="ktwp_help_tab-panel-icon"><svg class="ktwp_help_tab_othertabicon" version="1.1" id="Layer_1" height="16" width="16" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.88 103.53" style="enable-background:new 0 0 122.88 103.53" xml:space="preserve"><style type="text/css">.st0{fill-rule:evenodd;clip-rule:evenodd;}</style><g><path class="st0" d="M5.47,0h111.93c3.01,0,5.47,2.46,5.47,5.47v92.58c0,3.01-2.46,5.47-5.47,5.47H5.47 c-3.01,0-5.47-2.46-5.47-5.47V5.47C0,2.46,2.46,0,5.47,0L5.47,0z M31.84,38.55l17.79,18.42l2.14,2.13l-2.12,2.16L31.68,80.31 l-5.07-5l15.85-16.15L26.81,43.6L31.84,38.55L31.84,38.55z M94.1,79.41H54.69v-6.84H94.1V79.41L94.1,79.41z M38.19,9.83 c3.19,0,5.78,2.59,5.78,5.78s-2.59,5.78-5.78,5.78c-3.19,0-5.78-2.59-5.78-5.78S35,9.83,38.19,9.83L38.19,9.83z M18.95,9.83 c3.19,0,5.78,2.59,5.78,5.78s-2.59,5.78-5.78,5.78c-3.19,0-5.78-2.59-5.78-5.78S15.75,9.83,18.95,9.83L18.95,9.83z M7.49,5.41 h107.91c1.15,0,2.09,0.94,2.09,2.09v18.32H5.4V7.5C5.4,6.35,6.34,5.41,7.49,5.41L7.49,5.41z"></path></g></svg> </p>
              <p> <b>Open "Expert Mode" CLI Navigation</b> - this give you the option to switch your browser's display to an old-fashioned terminal mode where you may browse this site, view pages and images by typing text commands. Just like how we used to browse the web back in 1978!</p>
              <p class="ktwp_help_tab-panel-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
    </svg> </p><p> <b>Open Visual Settings</b> - This gives you controls to customize the visual display of this website to your liking: turn up or down the brightness, contrast, color temperature, hue, saturation, dark mode, and earthquake. Settings are saved per browser tab, so they will be remembered for your whole visit.</p>
      <p class="ktwp_help_tab-panel-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path d="M12.015 7c4.751 0 8.063 3.012 9.504 4.636-1.401 1.837-4.713 5.364-9.504 5.364-4.42 0-7.93-3.536-9.478-5.407 1.493-1.647 4.817-4.593 9.478-4.593zm0-2c-7.569 0-12.015 6.551-12.015 6.551s4.835 7.449 12.015 7.449c7.733 0 11.985-7.449 11.985-7.449s-4.291-6.551-11.985-6.551zm-.015 7l-3.36-2.171c-.405.625-.64 1.371-.64 2.171 0 2.209 1.791 4 4 4s4-1.791 4-4-1.791-4-4-4c-.742 0-1.438.202-2.033.554l2.033 3.446z"></path></svg> </p>
    <p><b>Open My Eyes</b> - Have you ever been engrossed in your work, when you suddenly realize someone is staring at your screen, watching everything you do over your shoulder? If not, this simulates the experience.</p>
      <p class="ktwp_help_tab-panel-icon"><svg height="16" width="16" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 431.855 431.855" xml:space="preserve"><g><path style="fill:#010002;" d="M215.936,0C96.722,0,0.008,96.592,0.008,215.814c0,119.336,96.714,216.041,215.927,216.041   c119.279,0,215.911-96.706,215.911-216.041C431.847,96.592,335.214,0,215.936,0z M231.323,335.962   c-5.015,4.463-10.827,6.706-17.411,6.706c-6.812,0-12.754-2.203-17.826-6.617c-5.08-4.406-7.625-10.575-7.625-18.501   c0-7.031,2.463-12.949,7.373-17.745c4.91-4.796,10.933-7.194,18.078-7.194c7.031,0,12.949,2.398,17.753,7.194   c4.796,4.796,7.202,10.713,7.202,17.745C238.858,325.362,236.346,331.5,231.323,335.962z M293.856,180.934   c-3.853,7.145-8.429,13.306-13.737,18.501c-5.292,5.194-14.81,13.924-28.548,26.198c-3.788,3.463-6.836,6.503-9.12,9.12   c-2.284,2.626-3.991,5.023-5.105,7.202c-1.122,2.178-1.983,4.357-2.593,6.535c-0.61,2.17-1.528,5.999-2.772,11.469   c-2.113,11.608-8.754,17.411-19.915,17.411c-5.804,0-10.681-1.894-14.656-5.69c-3.959-3.796-5.934-9.429-5.934-16.907   c0-9.372,1.455-17.493,4.357-24.361c2.886-6.869,6.747-12.892,11.543-18.086c4.804-5.194,11.274-11.356,19.427-18.501   c7.145-6.251,12.307-10.965,15.485-14.144c3.186-3.186,5.861-6.73,8.031-10.632c2.187-3.91,3.26-8.145,3.26-12.721   c0-8.933-3.308-16.46-9.957-22.597c-6.641-6.137-15.209-9.21-25.703-9.21c-12.282,0-21.321,3.097-27.125,9.291   c-5.804,6.194-10.705,15.314-14.729,27.369c-3.804,12.616-11.006,18.923-21.598,18.923c-6.251,0-11.526-2.203-15.826-6.609   c-4.292-4.406-6.438-9.177-6.438-14.314c0-10.6,3.406-21.346,10.21-32.23c6.812-10.884,16.745-19.899,29.807-27.036   c13.054-7.145,28.296-10.722,45.699-10.722c16.184,0,30.466,2.991,42.854,8.966c12.388,5.966,21.963,14.087,28.718,24.361   c6.747,10.266,10.128,21.427,10.128,33.482C299.635,165.473,297.709,173.789,293.856,180.934z"/></g></svg> </p>
      <p> <b>Open Help</b> - This help popup, silly! You just clicked it! Do you not remember?</p>
      <hr>
      <p><b>New - Draggable elements!</b> Several elements on this website, including these tabs, this popup message, and the "Hire Mike" badge in the lower right, can be dragged around with your mouse (or finger on mobile devices), to avoid them blocking content. Positions are remembered per tab, so as you navigate around the site, they will stay in the same place for your whole visit.</p>
      <p><b>Enjoy!</b></p>
			<!-- <button id="ktwp_help_tab-reset-button" style="width: 100%; padding: 8px; background: #808080; color: white; border: none; border-radius: 3px; cursor: pointer; margin-top: 10px;">RESET BUTTON TEXT, IF YOU WANT ONE</button> -->
        </div>
       <?php
}


// Add the popup control panel HTML to the footer
function ktwp_help_tab_add_control_panel_popup() {
/*note: ktwp-kupietabs-tab-div class will identify all tabs created this way so other instances of this framework—or any other plugin, like KupieTools Draggable Elements for instance—can find them. */
    ?>
    <div id="ktwp_help_tab-control" class="ktwp_help_tab-control">
       <button class="ktwp_help_tab-icon">
    <svg height="800px" width="800px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 431.855 431.855" xml:space="preserve"><g><path style="fill:#010002;" d="M215.936,0C96.722,0,0.008,96.592,0.008,215.814c0,119.336,96.714,216.041,215.927,216.041   c119.279,0,215.911-96.706,215.911-216.041C431.847,96.592,335.214,0,215.936,0z M231.323,335.962   c-5.015,4.463-10.827,6.706-17.411,6.706c-6.812,0-12.754-2.203-17.826-6.617c-5.08-4.406-7.625-10.575-7.625-18.501   c0-7.031,2.463-12.949,7.373-17.745c4.91-4.796,10.933-7.194,18.078-7.194c7.031,0,12.949,2.398,17.753,7.194   c4.796,4.796,7.202,10.713,7.202,17.745C238.858,325.362,236.346,331.5,231.323,335.962z M293.856,180.934   c-3.853,7.145-8.429,13.306-13.737,18.501c-5.292,5.194-14.81,13.924-28.548,26.198c-3.788,3.463-6.836,6.503-9.12,9.12   c-2.284,2.626-3.991,5.023-5.105,7.202c-1.122,2.178-1.983,4.357-2.593,6.535c-0.61,2.17-1.528,5.999-2.772,11.469   c-2.113,11.608-8.754,17.411-19.915,17.411c-5.804,0-10.681-1.894-14.656-5.69c-3.959-3.796-5.934-9.429-5.934-16.907   c0-9.372,1.455-17.493,4.357-24.361c2.886-6.869,6.747-12.892,11.543-18.086c4.804-5.194,11.274-11.356,19.427-18.501   c7.145-6.251,12.307-10.965,15.485-14.144c3.186-3.186,5.861-6.73,8.031-10.632c2.187-3.91,3.26-8.145,3.26-12.721   c0-8.933-3.308-16.46-9.957-22.597c-6.641-6.137-15.209-9.21-25.703-9.21c-12.282,0-21.321,3.097-27.125,9.291   c-5.804,6.194-10.705,15.314-14.729,27.369c-3.804,12.616-11.006,18.923-21.598,18.923c-6.251,0-11.526-2.203-15.826-6.609   c-4.292-4.406-6.438-9.177-6.438-14.314c0-10.6,3.406-21.346,10.21-32.23c6.812-10.884,16.745-19.899,29.807-27.036   c13.054-7.145,28.296-10.722,45.699-10.722c16.184,0,30.466,2.991,42.854,8.966c12.388,5.966,21.963,14.087,28.718,24.361   c6.747,10.266,10.128,21.427,10.128,33.482C299.635,165.473,297.709,173.789,293.856,180.934z"/></g></svg>
		
    <span class="ktwp_help_tab-hover-text">What are these tabs?</span>
</button>
		
    </div> <div ID="ktwp_help_tab-panel" class="ktwp_help_tab-panel ktwp-kupietabs-panel-div">
            <div class="ktwp_help_tab-panel-header">
               Help
                <button class="ktwp_help_tab-close-button">&times;</button>
            </div>
<?php ktwp_help_tab_plugin_content() ?>
		</div>
<script id="ktwp_help_tab_inline_script">
/* stop event listeners from bubbling */	['mousedown','mouseover','dragstart','touchstart','touchmove','click'].forEach(thisAction => {
document.getElementById("ktwp_help_tab-panel").addEventListener(thisAction, function(event) { event.stopPropagation();});});

/* I originally created a parent container so I could have a flexbox to append the divs to as children so multiple plugins' tabs stacked automatically; but I decided that's not needed, I'll just count the kupietab elements and multiply to calculate the right top, so it's set explicitly. 
*/

/* move the new tab to stack under tabs from other KupieTools plugins, if desired (which it probably is.) Remove this section if you don't want that. */ 

const ktwp_help_tab_numOfKupieTabs=document.getElementsByClassName("ktwp-kupietabs-tab-div").length; /* start at 0 so no offset from 182px */
const ktwp_help_tab_thisTab=document.getElementById("ktwp_help_tab-control");
	ktwp_help_tab_thisTab.classList.add("ktwp-kupietabs-tab-div"); /* have to do it this way because sometimes page optimizers defer scripts... this might not run at all until after all tabs have been added to the page */
	ktwp_help_tab_thisTab.style.top = (130 + ktwp_help_tab_numOfKupieTabs * 38) + "px";
ktwp_help_tab_thisTab.style.display = "block";
/* end move the new tab to stack under tabs from other KupieTools plugins */

	const ktwp_help_tab_thisPanel=document.getElementById("ktwp_help_tab-panel");
ktwp_help_tab_thisPanel.style.top = (140 + ktwp_help_tab_numOfKupieTabs * 38) + "px";
	ktwp_help_tab_thisPanel.style.left=20+"px";
</script>
    <?php
}
add_action('wp_footer', 'ktwp_help_tab_add_control_panel_popup');

/* End create UI Tab */

