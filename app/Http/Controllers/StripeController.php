<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class StripeController extends Controller
{
   
    public $stripe;
    public function __construct()
        {
            $this->stripe = new StripeClient(
                    config('stripe.api_key.secret')
            );
        }

    public function payment()
        {
            // Stripe-hosted page
            // --------------------------------------------------------------------------------------------
            // website products payments

            // $shippingRate = $this->stripe->shippingRates->create([
            //         'display_name' => 'Ground shipping',
            //         'type' => 'fixed_amount',
            //         'fixed_amount' => [
            //             'amount' => 500,
            //             'currency' => 'usd',
            //         ],
            //     ])->id;

            $session = $this->stripe->checkout->sessions->create(
            [

                    'mode' => 'payment',    // mode (payment[one time] , setup [charge] , subscription[set up fixed-price subscription])

                    'success_url' => 'https://www.google.com', // url to redirect after complete payments
                    'cancel_url' => 'https://www.facebook.com', // url to redirect after cancel payments

                    'line_items' => [
                        [
                            'price_data' => [
                                'product_data' => [
                                    'name' => 'T-shirt',
                                    'description' => 'comfortable cotton t-shirt',
                                    'images' => ['https://placehold.co/300x500/orange/white'],
                                    ],
                                'unit_amount' => 2000, // price *100
                                'currency' => 'usd',
                            ],
                            'quantity' => 1,
                        ],
                        [
                            'price_data' => [
                                    'product_data' => [
                                        'name' => 'T-shirt2',
                                    ],
                                    'currency' => 'usd',
                                    'unit_amount' => 3000, // price *100
                            ],
                            'quantity' => 2,
                        ],
                    ],
                    [
                        'shipping_options' => [
                                [
                                    'shipping_rate_data' => [
                                        'type' => 'fixed_amount',
                                        'fixed_amount' => [
                                            'amount' => 0, // for free shipping
                                            'currency' => 'usd',
                                        ],
                                        'display_name' => 'Free shipping',
                                        'delivery_estimate' => [
                                            'minimum' => [
                                                'unit' => 'business_day',
                                                'value' => 5,
                                            ],
                                            'maximum' => [
                                                'unit' => 'business_day',
                                                'value' => 7,
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                    ]
                ]);

                return redirect($session->url);
            }        
            
        public function create_stripe_product() 
        {
             //  create product catalog on stripe payment
            $product = $this->stripe->products->create([
                'name' => 'gold plan',
            ])->id;

            $price = $this->stripe->prices->create([
                'currency' => 'usd',
                'unit_amount' => 3000, // price *100
                'recurring' => [
                    'interval' => 'month'
                ],
                'product' => $product

            ])->id;
                        
            $coupon = $this->stripe->coupons->create([
            'duration' => 'repeating',
            'duration_in_months' => 3,
            'percent_off' => 10,
            ])->id;

            $promotionCode = $this->stripe->promotionCodes->create([
                'promotion' => [
                    // 'type' => 'coupon',
                    // 'coupon' => 'nVJYDOag',
                    'coupon' => $coupon,
                    'code' => 'VIPCODE'

                ],
            ])->id;

             $invoice = $this->stripe->invoices->create([
                'customer' => 'cus_NeZwdNtLEOXuvB',
                'collection_method' => 'send_invoice',
                'description' => 'bla bla bla',
                'due_date' => time() + 3600 * 24 * 7,
            ]);

            $this->stripe->invoices->sendInvoice(
                $in->id,
                [],
            );

              $session = $this->stripe->checkout->sessions->create([

                'customer_creation' => 'if_required',

                'mode' => 'payment',    // mode (payment[one time] , setup [charge] , subscription[set up fixed-price subscription])

                'allow_promotion_codes' => true,

                'success_url' => 'https://www.google.com', // url to redirect after complete payments

                'line_items' => [
                    [
                    // 'price' => $price,
                    'price' => 'price_1STR50CWY3ho8B5GBBEKew1T', // stripe dashboard product price
                    'quantity' => 1,
                    ],
                ],

                // 'discounts' => [[
                //     'coupon' => $coupon,
                // ] ],

              ]);

             return redirect($session->url);
        }

         public function subscription() 
        {

            $product = $this->stripe->products->create([
                'name' => 'pro plan',
            ])->id;

            $price = $this->stripe->prices->create([
                'currency' => 'usd',
                'unit_amount' => 3000, // price *100
                'recurring' => [
                    'interval' => 'month'
                ],
                'product' => $product

            ])->id;
                        
                $session = $this->stripe->checkout->sessions->create([

                'mode' => 'subscription',    // mode (payment[one time] , setup [charge] , subscription[set up fixed-price subscription])
                
                'allow_promotion_codes' => true,

                'success_url' => 'https://www.google.com', // url to redirect after complete payments
                'cancel_url' => 'https://www.facebook.com', // url to redirect after cancel payments

                'line_items' => [
                    [
                    'price' => $price,
                    'quantity' => 1,
                    ],
                ],

                // 'discounts' => [[
                //     'coupon' => $coupon,
                // ] ],

              ]);
             return redirect($session->url);
        }
        
        public function setup() 
        {


             return redirect($session->url);
        }
}
