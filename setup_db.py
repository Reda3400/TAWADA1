import os
import re

migrations_dir = '/mnt/Royma/TAWADA/database/migrations'
models_dir = '/mnt/Royma/TAWADA/app/Models'

schemas = {
    'roles': '''
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
''',
    'cities': '''
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->timestamps();
''',
    'destinations': '''
            $table->id();
            $table->string('name');
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
''',
    'partners': '''
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('company_name');
            $table->string('type'); // hotel, restaurant, activity, transport, guide
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
''',
    'hotels': '''
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price_per_night', 10, 2);
            $table->integer('stars')->default(3);
            $table->decimal('rating', 3, 2)->default(0);
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->string('category_tags')->nullable();
            $table->timestamps();
''',
    'restaurants': '''
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('average_price', 10, 2);
            $table->decimal('rating', 3, 2)->default(0);
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->string('category_tags')->nullable();
            $table->timestamps();
''',
    'activities': '''
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('duration_minutes');
            $table->decimal('rating', 3, 2)->default(0);
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->string('category_tags')->nullable();
            $table->timestamps();
''',
    'transports': '''
            $table->id();
            $table->foreignId('partner_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name'); // e.g. CTM, ONCF, Private Taxi
            $table->string('type'); // bus, train, private
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
''',
    'tour_guides': '''
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('languages'); // comma separated
            $table->text('bio')->nullable();
            $table->decimal('price_per_day', 10, 2);
            $table->decimal('rating', 3, 2)->default(0);
            $table->timestamps();
''',
    'trips': '''
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name')->nullable();
            $table->decimal('budget', 10, 2);
            $table->string('traveler_type');
            $table->json('interests')->nullable();
            $table->string('pace')->nullable();
            $table->integer('days');
            $table->string('status')->default('draft');
            $table->timestamps();
''',
    'itineraries': '''
            $table->id();
            $table->foreignId('trip_id')->constrained()->onDelete('cascade');
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->integer('day_number');
            $table->string('time_of_day'); // morning, afternoon, evening
            $table->string('item_type'); // hotel, restaurant, activity, transport
            $table->unsignedBigInteger('item_id'); // morphable or just generic
            $table->text('description')->nullable();
            $table->decimal('cost_estimate', 10, 2)->nullable();
            $table->integer('travel_time_minutes')->nullable();
            $table->timestamps();
''',
    'bookings': '''
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->string('bookable_type'); // hotel, restaurant, activity, transport, guide
            $table->unsignedBigInteger('bookable_id');
            $table->dateTime('booking_date');
            $table->string('status')->default('pending'); // pending, confirmed, rejected
            $table->decimal('total_price', 10, 2);
            $table->timestamps();
''',
    'payments': '''
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // pending, completed, failed
            $table->string('transaction_id')->nullable();
            $table->timestamps();
''',
    'reviews': '''
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reviewable_type');
            $table->unsignedBigInteger('reviewable_id');
            $table->integer('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
''',
    'travel_passes': '''
            $table->id();
            $table->foreignId('trip_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('qr_code')->unique();
            $table->string('travel_id')->unique();
            $table->json('emergency_info')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
''',
    'ai_sessions': '''
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('session_id')->unique();
            $table->json('context')->nullable(); // answers so far
            $table->json('current_profile')->nullable();
            $table->string('status')->default('active'); // active, completed
            $table->timestamps();
'''
}

def update_migrations():
    files = os.listdir(migrations_dir)
    for f in files:
        if not f.endswith('.php'): continue
        filepath = os.path.join(migrations_dir, f)
        for table, schema in schemas.items():
            if f'create_{table}_table' in f:
                with open(filepath, 'r') as file:
                    content = file.read()
                
                # Replace the content inside $table->timestamps(); or similar with our schema
                # Match the interior of Schema::create
                new_content = re.sub(r'Schema::create\(\'[^\']+\', function \(Blueprint \$table\) \{(.*?)\}\);',
                                     f"Schema::create('{table}', function (Blueprint $table) {{{schema}}});", 
                                     content, flags=re.DOTALL)
                with open(filepath, 'w') as file:
                    file.write(new_content)
                print(f"Updated {f}")

update_migrations()

# We also need to add relation to user migration
user_mig = [f for f in files if 'create_users_table' in f][0]
with open(os.path.join(migrations_dir, user_mig), 'r') as file:
    ucontent = file.read()
if 'role_id' not in ucontent:
    ucontent = re.sub(r'\$table->string\(\'email\'\)->unique\(\);', "$table->string('email')->unique();\n            $table->foreignId('role_id')->nullable()->constrained()->onDelete('set null');", ucontent)
    with open(os.path.join(migrations_dir, user_mig), 'w') as file:
        file.write(ucontent)
    print("Updated users migration")

