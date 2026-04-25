<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaceImagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('place_images')->insert([
            // Place 1: Alagalla Mountain Range
            ['id' => 1, 'place_id' => 1, 'image_path' => 'places/gallery/X1VqOdk4rpyQgwXgAQh3K7H9XBzyCkeY8NewCRon.jpg', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 10:34:08', 'updated_at' => '2026-04-25 10:34:08'],
            ['id' => 2, 'place_id' => 1, 'image_path' => 'places/gallery/wcG7x3eChvljZNjW63H0Jl22L7A8PTtF56JBwIcj.jpg', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 10:37:18', 'updated_at' => '2026-04-25 10:37:18'],
            ['id' => 3, 'place_id' => 1, 'image_path' => 'places/gallery/DLB7qx5HRHfH0InP1Dj3cVXe0MoI9gOMRVzMIhJA.jpg', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 10:37:27', 'updated_at' => '2026-04-25 10:37:27'],
            ['id' => 4, 'place_id' => 1, 'image_path' => 'places/gallery/g477WnltEePMLGNNRn81orpYdHdACiMWDElimJye.jpg', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 10:37:38', 'updated_at' => '2026-04-25 10:37:38'],
            ['id' => 5, 'place_id' => 1, 'image_path' => 'places/gallery/BGVmGnysXznNT1eLowa4z2KLL7ii29oAw98IrpVj.jpg', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 10:40:00', 'updated_at' => '2026-04-25 10:40:00'],
            ['id' => 91, 'place_id' => 1, 'image_path' => 'places/gallery/BroOlrPlFsz5pWbWmGkApg1muC7UYqTyhoIVqnHE.jpg', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 13:58:46', 'updated_at' => '2026-04-25 13:58:46'],

            // Place 2: Meeyan Ella Waterfall
            ['id' => 6, 'place_id' => 2, 'image_path' => 'places/gallery/bcnzLWY1VsSeY6GXnVs4YD0mEHK8QX4ShnyXGZSJ.jpg', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 10:44:03', 'updated_at' => '2026-04-25 10:44:03'],
            ['id' => 7, 'place_id' => 2, 'image_path' => 'places/gallery/lIi0NJ3y3ot9rG5STeYyDjGYN1FMnsKuod79UICe.webp', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 10:44:04', 'updated_at' => '2026-04-25 10:44:04'],
            ['id' => 8, 'place_id' => 2, 'image_path' => 'places/gallery/Gc2RDuCWJEqiradl9zDJ3C54ytT8IlCl2icUeHhd.webp', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 10:44:04', 'updated_at' => '2026-04-25 10:44:04'],
            ['id' => 9, 'place_id' => 2, 'image_path' => 'places/gallery/bvZ18qY9xbdQWANWdfpFqBBzzrjsKMd95KSb3TSt.webp', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 10:44:04', 'updated_at' => '2026-04-25 10:44:04'],

            // Place 3: Royal Botanical Gardens Peradeniya 
            ['id' => 81, 'place_id' => 3, 'image_path' => 'places/gallery/ffJ3CSX8dhJTEZMDyKj9PFpjnNHHm2zSjgMWnrDi.jpg', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 13:50:55', 'updated_at' => '2026-04-25 13:50:55'],
            ['id' => 82, 'place_id' => 3, 'image_path' => 'places/gallery/AQ1BhXVDsmG6TZJfVJ54guCmPGERW5mWBhAktsW4.jpg', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 13:50:55', 'updated_at' => '2026-04-25 13:50:55'],
            ['id' => 83, 'place_id' => 3, 'image_path' => 'places/gallery/IFWq7yJdjj5gqSNnPu7YGnLt1v1qDy8OiMJm9rvL.jpg', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 13:50:55', 'updated_at' => '2026-04-25 13:50:55'],
            ['id' => 84, 'place_id' => 3, 'image_path' => 'places/gallery/dP4pOW42G2Z6Z56kDW3kdRBdOtvDpyfCYwEA0LOz.jpg', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 13:50:55', 'updated_at' => '2026-04-25 13:50:55'],
            ['id' => 85, 'place_id' => 3, 'image_path' => 'places/gallery/eT75ve31aN1iV2j5cOfxHcjaoH8dMOjMsEzR7v3Q.jpg', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 13:51:53', 'updated_at' => '2026-04-25 13:51:53'],
            ['id' => 86, 'place_id' => 3, 'image_path' => 'places/gallery/4fUfwJRkvMobt2cbZ29yeAwqTMchx1ty7OkbiDvG.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 13:52:14', 'updated_at' => '2026-04-25 13:52:14'],
            ['id' => 87, 'place_id' => 3, 'image_path' => 'places/gallery/b1HSFn9eD3fcZMbuq7jeBoC6zF9Bwef7I7RcsDM4.jpg', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 13:53:36', 'updated_at' => '2026-04-25 13:53:36'],
            ['id' => 88, 'place_id' => 3, 'image_path' => 'places/gallery/LBqdrGYroieXmS5SaYG0PCVU29JeFXzwQFJiGGhH.jpg', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 13:53:36', 'updated_at' => '2026-04-25 13:53:36'],
            ['id' => 89, 'place_id' => 3, 'image_path' => 'places/gallery/tRVbNmHWanOV1nAYairsqnjVPUwZG0ldipsPZzKC.jpg', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 13:53:36', 'updated_at' => '2026-04-25 13:53:36'],
            ['id' => 90, 'place_id' => 3, 'image_path' => 'places/gallery/t4gPBTKVGwIrwWxsqItawUSNIldxGko0Fnh2U4kJ.jpg', 'caption' => null, 'sort_order' => 9, 'created_at' => '2026-04-25 13:53:36', 'updated_at' => '2026-04-25 13:53:36'],

            // Place 4: Pinnawala Elephant Orphanage 
            ['id' => 58, 'place_id' => 4, 'image_path' => 'places/gallery/DGNBusl8ygXOsM4mry6KrX6KVQrSe3O5rBVARYu1.jpg', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 12:30:57', 'updated_at' => '2026-04-25 12:30:57'],
            ['id' => 59, 'place_id' => 4, 'image_path' => 'places/gallery/WhhFiq3C5i9vt2fBrmL9CnFYFuB5NhVUeeBJZX8H.jpg', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 12:31:07', 'updated_at' => '2026-04-25 12:31:07'],
            ['id' => 61, 'place_id' => 4, 'image_path' => 'places/gallery/PbekJnDZ2pcJECvpcxNus3Pwa09y0F2httD9wZmq.jpg', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 12:32:15', 'updated_at' => '2026-04-25 12:32:15'],
            ['id' => 62, 'place_id' => 4, 'image_path' => 'places/gallery/m9arhDTd53detwDDqSP8QOzHJc6iwH1S3Y4eucvs.jpg', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 12:32:15', 'updated_at' => '2026-04-25 12:32:15'],
            ['id' => 63, 'place_id' => 4, 'image_path' => 'places/gallery/4913zK0SMk1AEWQf6WUuhgUVOwB88SB9aVhfAQSv.jpg', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 12:32:15', 'updated_at' => '2026-04-25 12:32:15'],
            ['id' => 64, 'place_id' => 4, 'image_path' => 'places/gallery/VY9lnln48nPIyODQIv1f1RRvc2mU2YkCcjlxvQ1q.jpg', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 12:32:16', 'updated_at' => '2026-04-25 12:32:16'],
            ['id' => 65, 'place_id' => 4, 'image_path' => 'places/gallery/EoM5qaZR6DEvot7EwzVk9KyxJSj9gCPnmB0r6TNl.webp', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 12:33:06', 'updated_at' => '2026-04-25 12:33:06'],
            ['id' => 66, 'place_id' => 4, 'image_path' => 'places/gallery/ufZzY0piWhHgEiv3B1FYWifmaAi8wJagkEiZl6rQ.webp', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 12:33:37', 'updated_at' => '2026-04-25 12:33:37'],
            ['id' => 67, 'place_id' => 4, 'image_path' => 'places/gallery/v9u4s8qL28hb0UD4yaenfzAG7x9nW6OtD8sjuLIE.webp', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 12:33:37', 'updated_at' => '2026-04-25 12:33:37'],
            ['id' => 68, 'place_id' => 4, 'image_path' => 'places/gallery/yN1IEc283lED4PPFVRM2F1LiS5AieTlhM5rQqoHU.webp', 'caption' => null, 'sort_order' => 9, 'created_at' => '2026-04-25 12:33:37', 'updated_at' => '2026-04-25 12:33:37'],

            // Place 5: Nelligala Int. Buddhist Centre
            ['id' => 48, 'place_id' => 5, 'image_path' => 'places/gallery/dML6KyqssZ8JrDBYaakazJdMiorlGjXdpETdmF7a.webp', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 12:22:09', 'updated_at' => '2026-04-25 12:22:09'],
            ['id' => 49, 'place_id' => 5, 'image_path' => 'places/gallery/ycwIrBMnka2ozg75YCrpPsjuJCHtx0ZtwbxqQDbg.jpg', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 50, 'place_id' => 5, 'image_path' => 'places/gallery/dE50HpPf6zqHgyLNoGFXa0PC2HPpyhuwpCHY5S4Z.jpg', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 51, 'place_id' => 5, 'image_path' => 'places/gallery/3nH9rAsz8y7LHb9UVPMffoPNdg3VX76EawycTOWI.jpg', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 52, 'place_id' => 5, 'image_path' => 'places/gallery/OR1a09sHwDwdoM8QEp7mvAqNMkTcbQpVpxPSloWW.jpg', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 53, 'place_id' => 5, 'image_path' => 'places/gallery/SkcJbJyRdc9Gqs1bj8PCUvFSUBgwQw5Mr2oycCS3.jpg', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 54, 'place_id' => 5, 'image_path' => 'places/gallery/s0oVascPQuEti4SIv3fAwf9agkWGVlE8YtDH5KD8.jpg', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 55, 'place_id' => 5, 'image_path' => 'places/gallery/KF5zuZb7nWnDP575OeOa4s8U2OGvc8W8pIwfc0DW.jpg', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 56, 'place_id' => 5, 'image_path' => 'places/gallery/ccnfRmC0TV2c90KgnB9dWBf08yQCoU8Dv3sFO5Cw.jpg', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],
            ['id' => 57, 'place_id' => 5, 'image_path' => 'places/gallery/es8N8udEJp5XZ73rN0DqbHtIVtmUwTflBShJEDEU.jpg', 'caption' => null, 'sort_order' => 9, 'created_at' => '2026-04-25 12:22:25', 'updated_at' => '2026-04-25 12:22:25'],

            // Place 6: National Railway Museum 
            ['id' => 38, 'place_id' => 6, 'image_path' => 'places/gallery/DilblTXxFnP17t61UvCDe8l0XhsVEeKWHn4853B4.webp', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 39, 'place_id' => 6, 'image_path' => 'places/gallery/YBWhdSpxbfM8GjSTr0qj8tw7cZacjAnJYcoLdj9Z.webp', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 40, 'place_id' => 6, 'image_path' => 'places/gallery/SvYlWorFj4czyNt2s3qCcu86ryOMsj9Uw0iqvDtl.webp', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 41, 'place_id' => 6, 'image_path' => 'places/gallery/gyqkcabXZcRkId8fE1spOLYMwPx8GgNbsEAKxY4q.jpg', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 42, 'place_id' => 6, 'image_path' => 'places/gallery/BJn6RihvJekiDjeyxCr2FlUSKyrQoFrhRxkpOLws.webp', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 43, 'place_id' => 6, 'image_path' => 'places/gallery/m2I4ZSFKnABVQFNR36ZwzacbSbetq9qcrZ4HMdhu.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 44, 'place_id' => 6, 'image_path' => 'places/gallery/A4TviFxotffqHg99fc8jwsJVsNo9bV47l9sxhc5o.webp', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 45, 'place_id' => 6, 'image_path' => 'places/gallery/NImHl3WQS2APkvtshwG80EIkER6tlhssSS3ICAdk.webp', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 46, 'place_id' => 6, 'image_path' => 'places/gallery/qpZfl4Cm1ES9gerSRX48bvULy1ydsSZ7SiixWEbD.webp', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],
            ['id' => 47, 'place_id' => 6, 'image_path' => 'places/gallery/1q3yLmq7f6dX1ypDCSkxN3pbNXLgiqo8FqQPujM3.webp', 'caption' => null, 'sort_order' => 9, 'created_at' => '2026-04-25 12:10:51', 'updated_at' => '2026-04-25 12:10:51'],

            // Place 7: Dawson Tower
            ['id' => 19, 'place_id' => 7, 'image_path' => 'places/gallery/ZDDJWtVvOt6jJ5kCtUKuiO1dSbungqVcja9hpJhc.jpg', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 11:14:17', 'updated_at' => '2026-04-25 11:14:17'],
            ['id' => 20, 'place_id' => 7, 'image_path' => 'places/gallery/arjUDCUAswiUSDINCbV9dmi1VDSTtDdoZdOf944m.webp', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 11:14:17', 'updated_at' => '2026-04-25 11:14:17'],
            ['id' => 21, 'place_id' => 7, 'image_path' => 'places/gallery/psjhCeZW3zEaZowvkT5nnlL0F9WHvXmJA06wjUf8.webp', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 11:14:18', 'updated_at' => '2026-04-25 11:14:18'],
            ['id' => 22, 'place_id' => 7, 'image_path' => 'places/gallery/pOLhuOrdVxm5Q31Y1XlAJzb1XNfL8M3LwqZYqzve.webp', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 11:14:18', 'updated_at' => '2026-04-25 11:14:18'],
            ['id' => 23, 'place_id' => 7, 'image_path' => 'places/gallery/5GPVC6qIWUNS85O4VFsbENkovQXdI7haHRyvqMEJ.webp', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 11:14:18', 'updated_at' => '2026-04-25 11:14:18'],
            ['id' => 24, 'place_id' => 7, 'image_path' => 'places/gallery/JeSUZjjPWw887kMTxxviThyfeq4anwiWvfrRmFiq.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 11:14:18', 'updated_at' => '2026-04-25 11:14:18'],
            ['id' => 25, 'place_id' => 7, 'image_path' => 'places/gallery/gyr0aFg4TT9bvTDuAr6YDbV8MVgnkQhUUYXJ22GJ.jpg', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 11:14:18', 'updated_at' => '2026-04-25 11:14:18'],
            ['id' => 26, 'place_id' => 7, 'image_path' => 'places/gallery/L3aZt0lJqZG8lOFn9ncUsihRSZwAJDMFLNJv2uHV.jpg', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 11:15:50', 'updated_at' => '2026-04-25 11:15:50'],
            ['id' => 27, 'place_id' => 7, 'image_path' => 'places/gallery/xQpEZzuJEPwniHH58SM6c9OiO6Zph5nQFh3Ypy48.jpg', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 11:15:50', 'updated_at' => '2026-04-25 11:15:50'],

            // Place 8: Geragama Tea Factory
            ['id' => 28, 'place_id' => 8, 'image_path' => 'places/gallery/LTHptXjfmJk6O1KMrRdeo5xYgrB96QSBYOK3xEFL.webp', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 29, 'place_id' => 8, 'image_path' => 'places/gallery/bQT56KGCL2ge3KJwQhQZRJ9XeS3smL1MwDJhBF1F.webp', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 30, 'place_id' => 8, 'image_path' => 'places/gallery/8OQdxw8G6GVTl41rOXf4Z7zU91D8xe13NqF8M0tD.jpg', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 31, 'place_id' => 8, 'image_path' => 'places/gallery/idzfbXP93Bpe3MAB9ZboH6ALcIJSCru1rdYMGBWA.webp', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 32, 'place_id' => 8, 'image_path' => 'places/gallery/BwBg2lYkJASGkk286UTIhRbmek5SrFGbjFMkssxf.webp', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 33, 'place_id' => 8, 'image_path' => 'places/gallery/hz1aC8gPRzBtKGpvdmB73FIVeDSL9mSClPTnM1Eo.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 34, 'place_id' => 8, 'image_path' => 'places/gallery/ZgcU05oKnW2QL2qoHzKUKgDnab9FFltQETCV5Cno.webp', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 35, 'place_id' => 8, 'image_path' => 'places/gallery/QT1PzluSt9rvuNsGvzMw5sZTuErYwhL6dCueAvpO.webp', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 36, 'place_id' => 8, 'image_path' => 'places/gallery/LEpg3E9PoGhf2ArzBuQWn9pl8ja991IbrSGp4iYm.webp', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],
            ['id' => 37, 'place_id' => 8, 'image_path' => 'places/gallery/yG2zSKgmBKsuLekI6XYk0olf7lclTfBuQ54E9GHk.webp', 'caption' => null, 'sort_order' => 9, 'created_at' => '2026-04-25 11:54:42', 'updated_at' => '2026-04-25 11:54:42'],

            // Place 9: Balana Fort 
            ['id' => 10, 'place_id' => 9, 'image_path' => 'places/gallery/0H8mE1ky4j414wkp5vcDlYyYZerJAa6JK7D9JOLR.webp', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 11:01:36', 'updated_at' => '2026-04-25 11:01:36'],
            ['id' => 12, 'place_id' => 9, 'image_path' => 'places/gallery/EXQjX7RO9k5iYVSsDeSW5TqCiRrQE1PTwP0IMVfq.webp', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 11:01:45', 'updated_at' => '2026-04-25 11:01:45'],
            ['id' => 13, 'place_id' => 9, 'image_path' => 'places/gallery/nF36SokO4eqiKVOlGxZRbZcrBABm20FV2myGUit4.jpg', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 11:03:00', 'updated_at' => '2026-04-25 11:03:00'],
            ['id' => 14, 'place_id' => 9, 'image_path' => 'places/gallery/cIky1ZksNQXIMeKU9sey8STaZOMjkmV4TkxOU9Wr.jpg', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 11:03:14', 'updated_at' => '2026-04-25 11:03:14'],
            ['id' => 15, 'place_id' => 9, 'image_path' => 'places/gallery/sLKKC0Wtd0DXTsmaHTqILMAirOTjeVXn1RMhcGag.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 11:06:18', 'updated_at' => '2026-04-25 11:06:18'],
            ['id' => 16, 'place_id' => 9, 'image_path' => 'places/gallery/1woo2TNgOjy4OlyFTRKBTFhy73EZdXjMspJMDPBR.webp', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 11:06:18', 'updated_at' => '2026-04-25 11:06:18'],
            ['id' => 17, 'place_id' => 9, 'image_path' => 'places/gallery/DHx8pqhcoLC883fjCIe0WHwabmrf3oqV0fd50nmb.webp', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 11:06:18', 'updated_at' => '2026-04-25 11:06:18'],
            ['id' => 18, 'place_id' => 9, 'image_path' => 'places/gallery/Kj8OdrJqSpn8CG2snpzXF6erdqWHNvygCnE2uJu2.webp', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 11:06:18', 'updated_at' => '2026-04-25 11:06:18'],

            // Place 10: Ranawana Purana Rajamaha Viharaya 
            ['id' => 69, 'place_id' => 10, 'image_path' => 'places/gallery/LH8vUUh5DqcRzlGmc2AVasWpB632SzpjpuolNaki.jpg', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 12:46:34', 'updated_at' => '2026-04-25 12:46:34'],
            ['id' => 70, 'place_id' => 10, 'image_path' => 'places/gallery/J9WMuUqb39kqnaF1IQAyDtG5aukMUW5Svd2roMnn.jpg', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 12:46:34', 'updated_at' => '2026-04-25 12:46:34'],
            ['id' => 71, 'place_id' => 10, 'image_path' => 'places/gallery/eM498Taaj54BvKu9eV1u5lf3HsYusiA4K1pz4oc1.webp', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 72, 'place_id' => 10, 'image_path' => 'places/gallery/tgW2kt1cm50cIJ6J7F5AjzvhIOo3JFlbrfbWlcbY.webp', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 73, 'place_id' => 10, 'image_path' => 'places/gallery/iD89LBAlE9Ogxy223qgKyJ0AdkfDHyxFHxopbLi0.webp', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 74, 'place_id' => 10, 'image_path' => 'places/gallery/WgsOj09v7MCYs1yRBMHUk3smnVfvWVid7rcUmWVY.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 75, 'place_id' => 10, 'image_path' => 'places/gallery/ze62v2CuvaDRgOpgCFbrT0mHEOk2SH5yofwKLTiB.webp', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 76, 'place_id' => 10, 'image_path' => 'places/gallery/1IQvqgUq4PWCdLkM5yOtyZprv12m0qmT4yOcMoy0.webp', 'caption' => null, 'sort_order' => 7, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 77, 'place_id' => 10, 'image_path' => 'places/gallery/d7TkkbtjEURXzcQKQZSjrEGig5H8zLKJ66wu0cXa.webp', 'caption' => null, 'sort_order' => 8, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 78, 'place_id' => 10, 'image_path' => 'places/gallery/seM6jOGId3IkzO3WAmYijfMdjqqTzdzaTpokXBMb.webp', 'caption' => null, 'sort_order' => 9, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 79, 'place_id' => 10, 'image_path' => 'places/gallery/v600CQttxnkcLNzjuEgfhYfP8zTv7WU6WtNzpG33.webp', 'caption' => null, 'sort_order' => 10, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],
            ['id' => 80, 'place_id' => 10, 'image_path' => 'places/gallery/CgyruKPGNOVvDaYdZSccm41DH2Ps9lEkHiBIYR6q.webp', 'caption' => null, 'sort_order' => 11, 'created_at' => '2026-04-25 12:46:35', 'updated_at' => '2026-04-25 12:46:35'],

            // Place 11: Pinnawala Zoological Gardens 
            ['id' => 92, 'place_id' => 11, 'image_path' => 'places/gallery/FClcURlyjOWTKNmCCHnOkCNH8ghHHSIShLli97FW.webp', 'caption' => null, 'sort_order' => 0, 'created_at' => '2026-04-25 14:14:38', 'updated_at' => '2026-04-25 14:14:38'],
            ['id' => 93, 'place_id' => 11, 'image_path' => 'places/gallery/jlqUB0XDFYfYi8titD59di9avnAlSfSzYOZtTEE5.jpg', 'caption' => null, 'sort_order' => 1, 'created_at' => '2026-04-25 14:14:48', 'updated_at' => '2026-04-25 14:14:48'],
            ['id' => 94, 'place_id' => 11, 'image_path' => 'places/gallery/YMpaA46sUrxOIBJENGSWQABo4tex1WzZzCCXIgPI.webp', 'caption' => null, 'sort_order' => 2, 'created_at' => '2026-04-25 14:15:04', 'updated_at' => '2026-04-25 14:15:04'],
            ['id' => 95, 'place_id' => 11, 'image_path' => 'places/gallery/luzBs092BxMiCX5yCee08ik67klYWIMGQotTVmJv.webp', 'caption' => null, 'sort_order' => 3, 'created_at' => '2026-04-25 14:15:04', 'updated_at' => '2026-04-25 14:15:04'],
            ['id' => 96, 'place_id' => 11, 'image_path' => 'places/gallery/ClAHhz45hCGZ1fEhhyDMEPBU9rub58b7osDBT9gn.jpg', 'caption' => null, 'sort_order' => 4, 'created_at' => '2026-04-25 14:15:04', 'updated_at' => '2026-04-25 14:15:04'],
            ['id' => 97, 'place_id' => 11, 'image_path' => 'places/gallery/9BwussPSN6cGIc1vQUgKuydSPSeDvG14KM4SMVgr.webp', 'caption' => null, 'sort_order' => 5, 'created_at' => '2026-04-25 14:15:04', 'updated_at' => '2026-04-25 14:15:04'],
            ['id' => 98, 'place_id' => 11, 'image_path' => 'places/gallery/ElvJ4pVeH6aVIjA08grOgd5qhN2aXlsvwKvSo2oL.jpg', 'caption' => null, 'sort_order' => 6, 'created_at' => '2026-04-25 14:15:04', 'updated_at' => '2026-04-25 14:15:04'],
        ]);
    }
}