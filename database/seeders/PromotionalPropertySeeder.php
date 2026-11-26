<?php
namespace Database\Seeders;

use App\Models\PromotionalProperty;
use Illuminate\Database\Seeder;

class PromotionalPropertySeeder extends Seeder
{
    public function run(): void
    {
        PromotionalProperty::updateOrCreate([], [
            'country'=>'India','city'=>'Dholera, Gujarat','brand_name'=>'Akash Infra','hotline'=>'+91 9818880789',
            'hero_title'=>'DHOLERA SIR','hero_subtitle'=>'By Akash Infra','hero_location'=>'At Dholera Sir, Gujarat',
            'hero_facts'=>['18 Meter Wide TP Road','High Appreciation Potential','Secure Investment of Your Future','920 Sq. Km City Area','359 Residential Plots'],
            'hero_heading'=>'1000 Sq. Yds','hero_description'=>'Multipurpose Land','hero_price'=>'35 Lacs* Onward',
            'overview_label'=>'OVERVIEW','overview_title'=>'WELCOME TO THE DHOLERA SIR - MULTIPURPOSE LAND',
            'overview_description'=>'Dholera Special Investment Region (DSIR) is India’s first Greenfield Smart City, planned as the largest node under the Delhi–Mumbai Industrial Corridor (DMIC). Backed by the Governments of India and Gujarat, it is being built as a world-class industrial and residential ecosystem unlike anything India has seen before.',
            'amenities_title'=>'ENHANCE YOUR EXPERIENCE WITH AMENITIES',
            'amenities'=>['Children’s Park','Yoga Park','Water Park','Party Lawn','Temple','4 Common Open Plots'],
            'amenity_items'=>[
                ['image'=>'public/assets/images/children-park.png','title'=>'Children’s Park','description'=>'A safe and enjoyable space for children.'],
                ['image'=>'public/assets/images/yoga.png','title'=>'Yoga Park','description'=>'A calm space for wellness and relaxation.'],
                ['image'=>'public/assets/images/water-park.png','title'=>'Water Park','description'=>'Fun and refreshing experiences for everyone.'],
                ['image'=>'public/assets/images/party-lawn.jpg','title'=>'Party Lawn','description'=>'A beautiful open space for celebrations.'],
                ['image'=>'public/assets/images/temple.png','title'=>'Temple','description'=>'A peaceful place for prayer and reflection.'],
                ['image'=>'public/assets/images/open-plots.png','title'=>'4 Common Open Plots','description'=>'Open green spaces for the community.'],
            ],
            'amenities_background_image'=>'public/assets/images/sketch.jpg',
            'price_label'=>'PRICE LIST','price_title'=>'ATTRACTIVE PRICING','plot_size'=>'100 Sq. Yds. Onwards','plot_price'=>'₹ 9000/Sq. Yds Onwards','payment_plan'=>'10/20/70',
            'price_items'=>[['name'=>'PLOT','size'=>'100 Sq. Yds. Onwards','price'=>'₹ 9000/Sq. Yds Onwards','button'=>'Price Breakup']],
            'price_background_image'=>'public/assets/images/sketch.jpg',
            'floorplan_title'=>'LAYOUTS & PLAN','gallery_title'=>'PROJECT IMAGES',
            'floorplans'=>['public/assets/images/floor-plan-1.jpg','public/assets/images/floor-plan-2.jpg','public/assets/images/floor-plan-1.jpg'],
            'floorplan_items'=>[['file'=>'public/assets/images/floor-plan-1.jpg'],['file'=>'public/assets/images/floor-plan-2.jpg'],['file'=>'public/assets/images/floor-plan-1.jpg']],
            'floorplan_background_image'=>'public/assets/images/sketch.jpg',
            'gallery_images'=>['public/assets/images/gallery-yoga.jpg','public/assets/images/gallery-land.jpg'],
            'gallery_items'=>[['image'=>'public/assets/images/gallery-yoga.jpg','title'=>'Project Gallery'],['image'=>'public/assets/images/gallery-land.jpg','title'=>'Community Gallery']],
            'gallery_background_image'=>'public/assets/images/sketch.jpg',
            'location_title'=>'LOCATION ADVANTAGES','location_description'=>'The Government of India is developing DMIC — the world’s largest infrastructure project — on the backbone of the 1,504 km Western Dedicated Freight Corridor. Dholera at 920 sq. km is the single largest of all 8 smart industrial townships under DMIC.',
            'location_advantages'=>['Ahmedabad — 95 km','Vadodara — 65 km','Bhavnagar — 65 km','Rajkot — 170 km'],
            'map_url'=>'https://www.google.com/maps?q=Dholera%20Gujarat&output=embed','developer_title'=>'AKASH INFRA',
            'developer_description'=>'A real estate developer focused on bringing affordable, legally sound residential land investments to buyers across Gujarat. Akash City 1 is a fully government-approved, architect-designed layout at the heart of India’s most consequential urban development project.',
            'overview_image'=>'public/assets/images/pool.jpg',
            'background_images'=>['public/assets/images/sketch.jpg'],'status'=>true,
        ]);
    }
}
