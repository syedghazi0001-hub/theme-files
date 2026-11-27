<?php
/** Cached REST representation of verified active Aspire network records. */
declare(strict_types=1);
if(!defined('ABSPATH')){exit;}
// No demo branch posts are auto-seeded: city coordinates do not verify that Aspire operates there.
function aspire_lab_network_branch_payload(): array {
    $cached=get_transient('aspire_network_branches_v3'); if(is_array($cached)) return $cached;
    $rows=array();
    foreach(Aspire_Lab_Data_Branches::active(0) as $branch){
        $id=(int)($branch['id']??0); if(!$id||''===trim((string)($branch['city']??''))||'0'===get_post_meta($id,'_aspire_map_active',true)||'1'===get_post_meta($id,'_aspire_network_invalid',true)) continue;
        $lat=get_post_meta($id,'_aspire_map_latitude',true);$lng=get_post_meta($id,'_aspire_map_longitude',true);
        if(!is_numeric($lat)||!is_numeric($lng)){$parsed=aspire_lab_branch_map_coordinates($id,Aspire_Lab_Core_Bridge::branch_field($id,'maps_link'));if(isset($parsed['lat'],$parsed['lng'])){$lat=$parsed['lat'];$lng=$parsed['lng'];}}
        $city=(string)($branch['city']??'');$precision='pin';$city_point=aspire_lab_map_city_coordinates($city);
        // Exact branch pins win. With city-only Core data, use the populated-place center so the branch is visible in the right city, and flag lower precision.
        if(!is_numeric($lat)||!is_numeric($lng)||(float)$lat < 23.0||(float)$lat > 38.5||(float)$lng < 60.0||(float)$lng > 78.5){
            if(isset($city_point[0],$city_point[1])){$lat=$city_point[0];$lng=$city_point[1];$precision='city';}
        }elseif(isset($city_point[0],$city_point[1])&&abs((float)$lat-(float)$city_point[0])<0.00005&&abs((float)$lng-(float)$city_point[1])<0.00005){
            $precision='city';
        }
        if(!is_numeric($lat)||!is_numeric($lng)||(float)$lat < 23.0||(float)$lat > 38.5||(float)$lng < 60.0||(float)$lng > 78.5) continue;
        $province=(string)get_post_meta($id,'_aspire_network_province',true);if(''===$province)$province=aspire_lab_map_city_province(strtolower(remove_accents($city)));
        $province_aliases=array('kpk'=>'khyber-pakhtunkhwa','ict'=>'islamabad-capital-territory','ajk'=>'azad-kashmir');$province=$province_aliases[$province]??$province;
        $type=(string)get_post_meta($id,'_aspire_network_type',true);if(!in_array($type,array('collection','stat_lab','hq'),true))$type='stat_lab'===($branch['location_type']??'')?'stat_lab':'collection';
        $directions=(string)get_post_meta($id,'_aspire_directions_url',true);if(''===$directions)$directions='https://www.google.com/maps?q='.rawurlencode((string)$lat.','.(string)$lng);
        $rows[]=array('id'=>$id,'name'=>(string)($branch['title']??get_the_title($id)),'city'=>$city,'province'=>$province,'type'=>$type,'lat'=>(float)$lat,'lng'=>(float)$lng,'precision'=>$precision,'address'=>(string)($branch['address']??''),'phone'=>(string)($branch['phone']??''),'timings'=>(string)($branch['timings']??''),'directions_url'=>esc_url_raw($directions),'nudge_x'=>(int)get_post_meta($id,'_aspire_map_nudge_x',true),'nudge_y'=>(int)get_post_meta($id,'_aspire_map_nudge_y',true));
    }
    set_transient('aspire_network_branches_v3',$rows,12*HOUR_IN_SECONDS);return $rows;
}
add_action('rest_api_init',function():void{register_rest_route('aspire/v1','/branches',array('methods'=>'GET','permission_callback'=>'__return_true','callback'=>static function(){return rest_ensure_response(aspire_lab_network_branch_payload());}));});
add_action('delete_post',function(int $post_id):void{if('aspire_branch'===get_post_type($post_id))delete_transient('aspire_network_branches_v3');});
add_action('save_post_aspire_branch',function():void{delete_transient('aspire_network_branches_v3');},100);
