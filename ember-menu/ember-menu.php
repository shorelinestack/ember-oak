<?php
/* Plugin Name: Ember Menu
Description: Steakhouse menu and fictional table requests.
Version: 1.0 */
defined('ABSPATH') || exit;
function ember_types(){
    register_post_type('ember_dish',['label'=>'Dinner menu','show_ui'=>true,'supports'=>['title','editor','custom-fields'],'menu_icon'=>'dashicons-food']);
    register_post_type('ember_table',['label'=>'Demo reservations','show_ui'=>true,'supports'=>['title'],'menu_icon'=>'dashicons-calendar']);
}
add_action('init','ember_types');
register_activation_hook(__FILE__,function(){
    ember_types();
    if(get_option('ember_seeded')) return;
    foreach([
        ['Oak-smoked burrata','Blistered tomatoes, basil oil, grilled sourdough',16,'Starters'],
        ['Coal-roasted beets','Whipped chèvre, pistachios, sherry vinegar',14,'Starters'],
        ['Dry-aged ribeye','16 oz, rosemary butter, black garlic jus',54,'Mains'],
        ['Cedar plank salmon','Charred lemon, fennel, smoked sea salt',34,'Mains'],
        ['Wild mushroom risotto','Porcini broth, sage, aged parmesan',26,'Mains'],
        ['Burnt honey custard','Caramelized sugar, pear, toasted hazelnuts',12,'Desserts']
    ] as [$name,$desc,$price,$course]){
        wp_insert_post(['post_type'=>'ember_dish','post_status'=>'publish','post_title'=>$name,'post_content'=>$desc,'meta_input'=>compact('price','course')]);
    }
    update_option('ember_seeded',1);
});
function ember_book(){
    check_admin_referer('ember_table');
    $date=sanitize_text_field($_POST['day']??'');
    $party=absint($_POST['party']??0);
    $hour=absint($_POST['hour']??0);
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||date('Y-m-d',strtotime($date))!==$date||$date<=wp_date('Y-m-d')||$party<1||$party>6||$hour<5||$hour>9) wp_die('Please choose a future dinner date and valid party size.');
    $id=wp_insert_post(['post_type'=>'ember_table','post_status'=>'private','post_title'=>"$date · $hour PM · Party of $party"]);
    if(!$id) wp_die('Please try again.');
    wp_safe_redirect(home_url('/?reserved=1#reserve'));
    exit;
}
add_action('admin_post_ember_reserve','ember_book');
add_action('admin_post_nopriv_ember_reserve','ember_book');
