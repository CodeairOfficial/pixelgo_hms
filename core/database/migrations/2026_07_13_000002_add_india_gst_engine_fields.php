<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add GST fields to bookings
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('tax_charge');
                }
                if (!Schema::hasColumn('bookings', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('bookings', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('bookings', 'customer_gstin')) {
                    $table->string('customer_gstin', 15)->nullable()->after('contact_info');
                }
                if (!Schema::hasColumn('bookings', 'place_of_supply')) {
                    $table->string('place_of_supply', 100)->nullable()->after('customer_gstin');
                }
                if (!Schema::hasColumn('bookings', 'gst_invoice_number')) {
                    $table->string('gst_invoice_number', 50)->nullable()->after('booking_number');
                }
            });
        }

        // 2. Add GST fields to booked_rooms
        if (Schema::hasTable('booked_rooms')) {
            Schema::table('booked_rooms', function (Blueprint $table) {
                if (!Schema::hasColumn('booked_rooms', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('tax_charge');
                }
                if (!Schema::hasColumn('booked_rooms', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('booked_rooms', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('booked_rooms', 'hsn_code')) {
                    $table->string('hsn_code', 10)->default('996311')->after('room_type_id');
                }
            });
        }

        // 3. Add GST fields to bar_orders
        if (Schema::hasTable('bar_orders')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('bar_orders', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('tax');
                }
                if (!Schema::hasColumn('bar_orders', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('bar_orders', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('bar_orders', 'tax_percent')) {
                    $table->decimal('tax_percent', 5, 2)->default(0)->after('igst_amount');
                }
                if (!Schema::hasColumn('bar_orders', 'customer_gstin')) {
                    $table->string('customer_gstin', 15)->nullable()->after('booking_id');
                }
                if (!Schema::hasColumn('bar_orders', 'hsn_code')) {
                    $table->string('hsn_code', 10)->default('996331')->after('order_number');
                }
                // Check if subtotal is missing (already exists in some POS designs)
                if (!Schema::hasColumn('bar_orders', 'subtotal')) {
                    $table->decimal('subtotal', 28, 8)->default(0)->after('table_no');
                }
                if (!Schema::hasColumn('bar_orders', 'vat_amount')) {
                    $table->decimal('vat_amount', 28, 8)->default(0)->after('total_amount')->comment('State Excise / VAT for alcohol');
                }
                if (!Schema::hasColumn('bar_orders', 'vat_percent')) {
                    $table->decimal('vat_percent', 5, 2)->default(0)->after('vat_amount');
                }
            });
        }

        // 4. Add GST fields to restaurant_orders
        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('restaurant_orders', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('tax_total');
                }
                if (!Schema::hasColumn('restaurant_orders', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('restaurant_orders', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('restaurant_orders', 'customer_gstin')) {
                    $table->string('customer_gstin', 15)->nullable()->after('payment_method');
                }
                if (!Schema::hasColumn('restaurant_orders', 'hsn_code')) {
                    $table->string('hsn_code', 10)->default('996331')->after('mode');
                }
            });
        }

        // 5. Add GST fields to resort_bookings
        if (Schema::hasTable('resort_bookings')) {
            Schema::table('resort_bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('resort_bookings', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('tax_amount');
                }
                if (!Schema::hasColumn('resort_bookings', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('resort_bookings', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('resort_bookings', 'customer_gstin')) {
                    $table->string('customer_gstin', 15)->nullable()->after('paid_amount');
                }
                if (!Schema::hasColumn('resort_bookings', 'place_of_supply')) {
                    $table->string('place_of_supply', 100)->nullable()->after('customer_gstin');
                }
                if (!Schema::hasColumn('resort_bookings', 'hsn_code')) {
                    $table->string('hsn_code', 10)->default('996311')->after('resort_package_id');
                }
            });
        }

        // 6. Add GST fields to event_bookings
        if (Schema::hasTable('event_bookings')) {
            Schema::table('event_bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('event_bookings', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('tax');
                }
                if (!Schema::hasColumn('event_bookings', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('event_bookings', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('event_bookings', 'customer_gstin')) {
                    $table->string('customer_gstin', 15)->nullable()->after('paid_amount');
                }
                if (!Schema::hasColumn('event_bookings', 'tax_percent')) {
                    $table->decimal('tax_percent', 5, 2)->default(18.0)->after('igst_amount');
                }
                if (!Schema::hasColumn('event_bookings', 'hsn_code')) {
                    $table->string('hsn_code', 10)->default('996311')->after('package_id');
                }
            });
        }

        // 7. Add GSTIN and state fields to guests & users
        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $table) {
                if (!Schema::hasColumn('guests', 'gstin')) {
                    $table->string('gstin', 15)->nullable()->after('id_proof_number');
                }
                if (!Schema::hasColumn('guests', 'billing_state_code')) {
                    $table->string('billing_state_code', 2)->nullable()->after('gstin');
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'gstin')) {
                    $table->string('gstin', 15)->nullable()->after('mobile');
                }
                if (!Schema::hasColumn('users', 'billing_state_code')) {
                    $table->string('billing_state_code', 2)->nullable()->after('gstin');
                }
            });
        }

        // 8. Add state_code & bar VAT/excise configuration to settings and outlets
        if (Schema::hasTable('hotel_settings')) {
            Schema::table('hotel_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('hotel_settings', 'state_code')) {
                    $table->string('state_code', 2)->nullable()->after('gstin')->comment('State Code for GST Place of Business');
                }
            });
        }

        if (Schema::hasTable('resort_settings')) {
            Schema::table('resort_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('resort_settings', 'state_code')) {
                    $table->string('state_code', 2)->nullable()->after('gstin')->comment('State Code for GST Place of Business');
                }
            });
        }

        if (Schema::hasTable('business_outlets')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                if (!Schema::hasColumn('business_outlets', 'state_code')) {
                    $table->string('state_code', 2)->nullable()->after('gst_number')->comment('State Code for GST Place of Business');
                }
                if (!Schema::hasColumn('business_outlets', 'vat_percent')) {
                    $table->decimal('vat_percent', 5, 2)->default(0)->after('state_code')->comment('State Excise / VAT for alcohol in this outlet');
                }
            });
        }

        // 9. Create GST Credit Notes Table
        if (!Schema::hasTable('gst_credit_notes')) {
            Schema::create('gst_credit_notes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id');
                $table->string('credit_note_number', 50)->unique();
                $table->string('original_invoice_number', 50)->nullable();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->string('booking_type', 30)->nullable()->comment('hotel, resort, event, restaurant, bar');
                $table->decimal('subtotal', 28, 8)->default(0);
                $table->decimal('tax_amount', 28, 8)->default(0);
                $table->decimal('cgst_amount', 28, 8)->default(0);
                $table->decimal('sgst_amount', 28, 8)->default(0);
                $table->decimal('igst_amount', 28, 8)->default(0);
                $table->decimal('vat_amount', 28, 8)->default(0);
                $table->decimal('total_amount', 28, 8)->default(0);
                $table->string('reason', 191)->nullable();
                $table->timestamps();

                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                $table->index(['booking_id', 'booking_type']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gst_credit_notes');

        if (Schema::hasTable('business_outlets')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                $table->dropColumn(['state_code', 'vat_percent']);
            });
        }

        if (Schema::hasTable('resort_settings')) {
            Schema::table('resort_settings', function (Blueprint $table) {
                $table->dropColumn('state_code');
            });
        }

        if (Schema::hasTable('hotel_settings')) {
            Schema::table('hotel_settings', function (Blueprint $table) {
                $table->dropColumn('state_code');
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['gstin', 'billing_state_code']);
            });
        }

        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $table) {
                $table->dropColumn(['gstin', 'billing_state_code']);
            });
        }

        if (Schema::hasTable('event_bookings')) {
            Schema::table('event_bookings', function (Blueprint $table) {
                $table->dropColumn(['cgst_amount', 'sgst_amount', 'igst_amount', 'customer_gstin', 'tax_percent', 'hsn_code']);
            });
        }

        if (Schema::hasTable('resort_bookings')) {
            Schema::table('resort_bookings', function (Blueprint $table) {
                $table->dropColumn(['cgst_amount', 'sgst_amount', 'igst_amount', 'customer_gstin', 'place_of_supply', 'hsn_code']);
            });
        }

        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->dropColumn(['cgst_amount', 'sgst_amount', 'igst_amount', 'customer_gstin', 'hsn_code']);
            });
        }

        if (Schema::hasTable('bar_orders')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                $table->dropColumn(['subtotal', 'cgst_amount', 'sgst_amount', 'igst_amount', 'tax_percent', 'customer_gstin', 'hsn_code', 'vat_amount', 'vat_percent']);
            });
        }

        if (Schema::hasTable('booked_rooms')) {
            Schema::table('booked_rooms', function (Blueprint $table) {
                $table->dropColumn(['cgst_amount', 'sgst_amount', 'igst_amount', 'hsn_code']);
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn(['cgst_amount', 'sgst_amount', 'igst_amount', 'customer_gstin', 'place_of_supply', 'gst_invoice_number']);
            });
        }
    }
};
