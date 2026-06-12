<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@webtintuc.vn'],
            [
                'name'     => 'Quản trị viên',
                'email'    => 'admin@webtintuc.vn',
                'password' => bcrypt('admin123'),
            ]
        );

        // Create categories
        $categories = [
            [
                'name'        => 'Công nghệ',
                'slug'        => 'cong-nghe',
                'description' => 'Tin tức về công nghệ, AI, phần mềm, thiết bị điện tử mới nhất',
                'color'       => 'teal',
                'icon'        => '💻',
            ],
            [
                'name'        => 'Thể thao',
                'slug'        => 'the-thao',
                'description' => 'Tin tức bóng đá, bóng rổ, tennis và các môn thể thao khác',
                'color'       => 'pink',
                'icon'        => '⚽',
            ],
            [
                'name'        => 'Giáo dục',
                'slug'        => 'giao-duc',
                'description' => 'Tin tức giáo dục, tuyển sinh, học bổng và đào tạo',
                'color'       => 'lavender',
                'icon'        => '📚',
            ],
            [
                'name'        => 'Giải trí',
                'slug'        => 'giai-tri',
                'description' => 'Tin tức phim ảnh, âm nhạc, nghệ sĩ và showbiz',
                'color'       => 'peach',
                'icon'        => '🎬',
            ],
            [
                'name'        => 'Đời sống',
                'slug'        => 'doi-song',
                'description' => 'Tin tức sức khỏe, gia đình, du lịch và phong cách sống',
                'color'       => 'ochre',
                'icon'        => '🌿',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $catIds = Category::pluck('id', 'slug');

        // Sample articles
        $articles = [
            // Công nghệ
            [
                'category_id'  => $catIds['cong-nghe'],
                'title'        => 'ChatGPT-5 ra mắt với khả năng lý luận vượt trội, OpenAI tuyên bố đây là bước ngoặt của AI',
                'slug'         => 'chatgpt-5-ra-mat-kha-nang-ly-luan-vuot-troi',
                'excerpt'      => 'OpenAI chính thức ra mắt ChatGPT-5 với khả năng lý luận logic và giải quyết vấn đề phức tạp vượt xa phiên bản tiền nhiệm, mở ra kỷ nguyên mới cho trí tuệ nhân tạo.',
                'content'      => '<p>OpenAI vừa chính thức ra mắt ChatGPT-5, phiên bản mới nhất của mô hình ngôn ngữ lớn nổi tiếng nhất thế giới. Theo công ty, ChatGPT-5 có khả năng lý luận logic và giải quyết các bài toán phức tạp vượt xa phiên bản GPT-4.</p><p>Điểm nổi bật nhất của ChatGPT-5 là khả năng "chain-of-thought reasoning" - tức là mô hình có thể suy nghĩ từng bước một trước khi đưa ra câu trả lời, tương tự như cách con người tiếp cận vấn đề phức tạp.</p><h2>Những cải tiến đáng chú ý</h2><p>Theo OpenAI, ChatGPT-5 đạt điểm số ấn tượng trong nhiều bài kiểm tra chuẩn về toán học, lập trình và khoa học. Mô hình này có thể giải các bài toán Olympiad mà trước đây chỉ có học sinh xuất sắc mới làm được.</p><p>Ngoài ra, ChatGPT-5 còn được tích hợp khả năng phân tích hình ảnh và video tốt hơn, cùng với khả năng hiểu ngữ cảnh dài hơn lên tới 128K token.</p><h2>Tác động đến ngành công nghiệp</h2><p>Sự ra mắt của ChatGPT-5 được dự báo sẽ tác động mạnh mẽ đến nhiều ngành công nghiệp, đặc biệt là giáo dục, y tế và lập trình phần mềm.</p>',
                'image'        => 'https://picsum.photos/seed/tech1/800/450',
                'author'       => 'Nguyễn Minh Tuấn',
                'tags'         => 'AI, ChatGPT, OpenAI, công nghệ',
                'views'        => 15420,
                'is_featured'  => true,
                'published_at' => Carbon::now()->subHours(2),
            ],
            [
                'category_id'  => $catIds['cong-nghe'],
                'title'        => 'Apple ra mắt iPhone 17 với chip A19 Pro mạnh mẽ nhất từ trước đến nay',
                'slug'         => 'apple-ra-mat-iphone-17-chip-a19-pro',
                'excerpt'      => 'Apple vừa ra mắt dòng iPhone 17 với chip A19 Pro, hứa hẹn hiệu suất vượt trội và pin cải tiến đáng kể so với thế hệ trước.',
                'content'      => '<p>Apple vừa tổ chức sự kiện ra mắt iPhone 17 tại Steve Jobs Theater, Cupertino. Dòng iPhone 17 bao gồm 4 phiên bản: iPhone 17, iPhone 17 Plus, iPhone 17 Pro và iPhone 17 Pro Max.</p><p>Điểm nhấn lớn nhất là chip A19 Pro được sản xuất trên tiến trình 2nm, mang lại hiệu suất tăng 30% và tiêu thụ năng lượng giảm 20% so với chip A18 Pro.</p><h2>Camera cải tiến vượt bậc</h2><p>iPhone 17 Pro Max được trang bị cụm camera 200MP với khả năng quay video 8K. Tính năng chụp ảnh thiên văn (Astronomy Photography) cho phép người dùng chụp ảnh dải ngân hà ngay từ iPhone.</p><p>Apple cũng giới thiệu tính năng AI Camera Intelligence, sử dụng trí tuệ nhân tạo để tự động nhận diện chủ thể và tối ưu hóa thông số chụp ảnh.</p>',
                'image'        => 'https://picsum.photos/seed/tech2/800/450',
                'author'       => 'Trần Thị Hương',
                'tags'         => 'Apple, iPhone, smartphone, công nghệ',
                'views'        => 8932,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subHours(5),
            ],
            [
                'category_id'  => $catIds['cong-nghe'],
                'title'        => 'Meta Quest 4 ra mắt: Kính thực tế ảo mỏng nhất, nhẹ nhất lịch sử',
                'slug'         => 'meta-quest-4-ra-mat-kinh-thuc-te-ao',
                'excerpt'      => 'Meta công bố Quest 4 với thiết kế siêu mỏng, màn hình micro-OLED 4K và thời lượng pin 8 giờ liên tục.',
                'content'      => '<p>Meta chính thức ra mắt Quest 4, chiếc kính thực tế ảo được mong đợi nhất năm 2024. Với trọng lượng chỉ 280gram và độ dày giảm 40% so với Quest 3, đây là bước tiến đáng kể trong thiết kế phần cứng VR.</p><p>Meta Quest 4 sử dụng màn hình micro-OLED với độ phân giải 4K cho mỗi mắt, mang lại trải nghiệm hình ảnh sắc nét và màu sắc sống động hơn bao giờ hết.</p>',
                'image'        => 'https://picsum.photos/seed/tech3/800/450',
                'author'       => 'Lê Văn Đức',
                'tags'         => 'Meta, VR, Quest, thực tế ảo',
                'views'        => 5210,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDay(),
            ],
            [
                'category_id'  => $catIds['cong-nghe'],
                'title'        => 'Google DeepMind công bố AlphaFold 3 giải mã cấu trúc protein phức tạp nhất',
                'slug'         => 'google-deepmind-alphafold-3-cau-truc-protein',
                'excerpt'      => 'AlphaFold 3 của Google DeepMind có thể dự đoán cấu trúc 3D của bất kỳ phân tử sinh học nào, mở ra cơ hội đột phá trong phát triển thuốc.',
                'content'      => '<p>Google DeepMind vừa công bố AlphaFold 3, phiên bản nâng cấp mạnh mẽ của hệ thống AI tiên phong trong việc dự đoán cấu trúc protein. Theo công ty, AlphaFold 3 không chỉ giải mã protein mà còn có thể phân tích DNA, RNA và các phân tử nhỏ khác.</p><p>Đây được coi là bước đột phá lớn trong lĩnh vực nghiên cứu y học và phát triển thuốc, với tiềm năng rút ngắn quá trình nghiên cứu từ nhiều thập kỷ xuống còn vài năm.</p>',
                'image'        => 'https://picsum.photos/seed/tech4/800/450',
                'author'       => 'Phạm Thị Lan',
                'tags'         => 'Google, AI, khoa học, y học',
                'views'        => 4120,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(2),
            ],
            // Thể thao
            [
                'category_id'  => $catIds['the-thao'],
                'title'        => 'Tuyển Việt Nam giành vé dự World Cup 2026 sau trận thắng lịch sử',
                'slug'         => 'tuyen-viet-nam-gianh-ve-world-cup-2026',
                'excerpt'      => 'Đội tuyển Việt Nam đã có trận thắng lịch sử để chính thức giành tấm vé dự World Cup 2026 lần đầu tiên trong lịch sử bóng đá nước nhà.',
                'content'      => '<p>Sân vận động Mỹ Đình vỡ òa trong niềm vui khi Đội tuyển bóng đá Việt Nam chính thức giành tấm vé dự vòng chung kết FIFA World Cup 2026 lần đầu tiên trong lịch sử. Chiến thắng 2-1 trước đội tuyển Nhật Bản tại vòng loại cuối đã viết nên trang sử vàng cho bóng đá Việt Nam.</p><p>Hai bàn thắng đẹp mắt của Văn Toàn và Công Phượng đã đem lại chiến thắng cho Đội tuyển Việt Nam, trước bàn rút ngắn tỷ số của đối thủ ở phút 80.</p><h2>Kỳ tích lịch sử</h2><p>Đây là lần đầu tiên trong lịch sử 100 năm bóng đá Việt Nam, đội tuyển quốc gia đặt chân đến vòng chung kết World Cup. Thành tích này được coi là kỳ tích vĩ đại nhất của bóng đá Đông Nam Á.</p>',
                'image'        => 'https://picsum.photos/seed/sport1/800/450',
                'author'       => 'Hoàng Văn Minh',
                'tags'         => 'bóng đá, Việt Nam, World Cup, thể thao',
                'views'        => 25800,
                'is_featured'  => true,
                'published_at' => Carbon::now()->subHours(3),
            ],
            [
                'category_id'  => $catIds['the-thao'],
                'title'        => 'Novak Djokovic vô địch Wimbledon lần thứ 8 ở tuổi 38',
                'slug'         => 'djokovic-vo-dich-wimbledon-lan-8-tuoi-38',
                'excerpt'      => 'Tay vợt huyền thoại người Serbia tiếp tục khẳng định đẳng cấp khi giành danh hiệu Wimbledon lần thứ 8 trong sự nghiệp.',
                'content'      => '<p>Novak Djokovic tiếp tục viết thêm trang sử vĩ đại khi giành danh hiệu Wimbledon lần thứ 8, vượt qua Carlos Alcaraz trong trận chung kết kịch tính 5 set. Chiến thắng này nâng tổng số Grand Slam của Djokovic lên con số 25.</p>',
                'image'        => 'https://picsum.photos/seed/sport2/800/450',
                'author'       => 'Ngô Thị Mai',
                'tags'         => 'tennis, Wimbledon, Djokovic, thể thao',
                'views'        => 9340,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subHours(6),
            ],
            [
                'category_id'  => $catIds['the-thao'],
                'title'        => 'Olympic 2028 Los Angeles: Việt Nam chuẩn bị đội ngũ vận động viên trẻ tài năng',
                'slug'         => 'olympic-2028-los-angeles-viet-nam-chuan-bi',
                'excerpt'      => 'Ủy ban Olympic Việt Nam công bố kế hoạch đầu tư phát triển vận động viên trẻ hướng đến Thế vận hội 2028 tại Los Angeles.',
                'content'      => '<p>Ủy ban Olympic Việt Nam vừa công bố Kế hoạch Chiến lược 2025-2028 với mục tiêu giành ít nhất 2 huy chương tại Olympic 2028 Los Angeles. Đây là chương trình đầu tư quy mô lớn nhất từ trước đến nay của thể thao Việt Nam.</p>',
                'image'        => 'https://picsum.photos/seed/sport3/800/450',
                'author'       => 'Trần Văn Hải',
                'tags'         => 'Olympic, thể thao, Việt Nam',
                'views'        => 3210,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(1),
            ],
            // Giáo dục
            [
                'category_id'  => $catIds['giao-duc'],
                'title'        => 'Bộ Giáo dục công bố phương án thi tốt nghiệp THPT 2025 mới nhất',
                'slug'         => 'bo-giao-duc-phuong-an-thi-tot-nghiep-2025',
                'excerpt'      => 'Bộ GD&ĐT chính thức công bố phương án thi tốt nghiệp THPT năm 2025 với nhiều thay đổi quan trọng về cấu trúc đề thi và môn thi.',
                'content'      => '<p>Bộ Giáo dục và Đào tạo vừa chính thức ban hành Thông tư quy định về Kỳ thi tốt nghiệp THPT năm 2025, với nhiều thay đổi quan trọng nhằm phù hợp với chương trình giáo dục mới.</p><p>Theo phương án mới, học sinh sẽ thi 4 môn bắt buộc: Toán, Ngữ văn, Ngoại ngữ và 1 môn lựa chọn từ tổ hợp Khoa học tự nhiên hoặc Khoa học xã hội. Đề thi có cấu trúc 60% trắc nghiệm, 40% tự luận.</p>',
                'image'        => 'https://picsum.photos/seed/edu1/800/450',
                'author'       => 'Nguyễn Thị Thu',
                'tags'         => 'giáo dục, thi cử, THPT, học sinh',
                'views'        => 18700,
                'is_featured'  => true,
                'published_at' => Carbon::now()->subHours(4),
            ],
            [
                'category_id'  => $catIds['giao-duc'],
                'title'        => 'Học bổng Chính phủ Nhật Bản 2025: Cơ hội vàng cho sinh viên Việt Nam',
                'slug'         => 'hoc-bong-chinh-phu-nhat-ban-2025',
                'excerpt'      => 'Chính phủ Nhật Bản thông báo mở rộng chương trình học bổng MEXT 2025 với số lượng suất học bổng tăng 30% dành cho sinh viên Việt Nam.',
                'content'      => '<p>Đại sứ quán Nhật Bản tại Hà Nội vừa thông báo chương trình học bổng Chính phủ Nhật Bản (MEXT) 2025 đã chính thức mở đơn đăng ký. Năm nay, số lượng học bổng tăng 30% so với năm trước, lên đến 500 suất dành riêng cho sinh viên Việt Nam.</p>',
                'image'        => 'https://picsum.photos/seed/edu2/800/450',
                'author'       => 'Lê Thị Bảo Châu',
                'tags'         => 'học bổng, Nhật Bản, du học, sinh viên',
                'views'        => 11200,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(1),
            ],
            [
                'category_id'  => $catIds['giao-duc'],
                'title'        => 'Các trường đại học hàng đầu Việt Nam công bố điểm chuẩn 2025',
                'slug'         => 'diem-chuan-dai-hoc-hang-dau-viet-nam-2025',
                'excerpt'      => 'Điểm chuẩn xét tuyển đại học 2025 của nhiều trường có xu hướng tăng nhẹ so với năm trước, đặc biệt các ngành y dược và công nghệ thông tin.',
                'content'      => '<p>Hàng loạt trường đại học hàng đầu Việt Nam đã công bố điểm chuẩn xét tuyển năm 2025. Nhìn chung, điểm chuẩn tại các trường top đầu tăng 0.5 đến 1 điểm so với năm 2024.</p>',
                'image'        => 'https://picsum.photos/seed/edu3/800/450',
                'author'       => 'Vũ Thanh Tùng',
                'tags'         => 'đại học, điểm chuẩn, tuyển sinh',
                'views'        => 22300,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(2),
            ],
            // Giải trí
            [
                'category_id'  => $catIds['giai-tri'],
                'title'        => 'Sơn Tùng M-TP phát hành album mới sau 5 năm vắng bóng: "Bức tranh trăn trở"',
                'slug'         => 'son-tung-mtp-album-moi-buc-tranh-tran-tro',
                'excerpt'      => 'Ca sĩ Sơn Tùng M-TP bất ngờ tung ra album phòng thu thứ 3 mang tên "Bức tranh trăn trở" sau 5 năm vắng bóng, gây sốt khắp mạng xã hội.',
                'content'      => '<p>Sau 5 năm im ắng, Sơn Tùng M-TP chính thức trở lại với album phòng thu thứ 3 mang tên "Bức tranh trăn trở". Album gồm 10 bài hát, kết hợp giữa pop, R&B và âm nhạc dân gian Việt Nam theo phong cách hiện đại.</p><p>Chỉ trong 24 giờ đầu phát hành, album đã đạt hơn 10 triệu lượt nghe trên các nền tảng streaming, phá vỡ mọi kỷ lục trước đó của nghệ sĩ Việt.</p>',
                'image'        => 'https://picsum.photos/seed/ent1/800/450',
                'author'       => 'Trịnh Thảo Ngân',
                'tags'         => 'âm nhạc, Sơn Tùng, album, giải trí',
                'views'        => 31400,
                'is_featured'  => true,
                'published_at' => Carbon::now()->subHours(1),
            ],
            [
                'category_id'  => $catIds['giai-tri'],
                'title'        => 'Phim điện ảnh Việt "Tháng Năm Rực Rỡ 2" lập kỷ lục phòng vé 200 tỷ đồng',
                'slug'         => 'phim-thang-nam-ruc-ro-2-ky-luc-200-ty',
                'excerpt'      => 'Bộ phim Tháng Năm Rực Rỡ 2 đã chính thức phá vỡ kỷ lục phòng vé Việt Nam khi đạt doanh thu 200 tỷ đồng chỉ sau 2 tuần công chiếu.',
                'content'      => '<p>Bộ phim điện ảnh "Tháng Năm Rực Rỡ 2" do đạo diễn Nguyễn Quang Dũng thực hiện đã chính thức cán mốc 200 tỷ đồng doanh thu phòng vé, trở thành bộ phim Việt Nam ăn khách nhất mọi thời đại.</p>',
                'image'        => 'https://picsum.photos/seed/ent2/800/450',
                'author'       => 'Đặng Minh Châu',
                'tags'         => 'phim, điện ảnh, giải trí',
                'views'        => 14200,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subHours(8),
            ],
            [
                'category_id'  => $catIds['giai-tri'],
                'title'        => 'BLACKPINK thông báo world tour 2025: Hà Nội và TP.HCM có trong lịch trình',
                'slug'         => 'blackpink-world-tour-2025-ha-noi-hcm',
                'excerpt'      => 'Nhóm nhạc K-pop đình đám BLACKPINK xác nhận Việt Nam sẽ là điểm đến trong World Tour BORN PINK 2025 với 2 đêm diễn tại Hà Nội và TP.HCM.',
                'content'      => '<p>BLACKPINK chính thức xác nhận Việt Nam sẽ có mặt trong danh sách các quốc gia của World Tour BORN PINK 2025. Hai đêm diễn dự kiến diễn ra vào tháng 8/2025 tại Hà Nội và TP.HCM.</p>',
                'image'        => 'https://picsum.photos/seed/ent3/800/450',
                'author'       => 'Kim Linh',
                'tags'         => 'K-pop, BLACKPINK, concert, âm nhạc',
                'views'        => 19800,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(1),
            ],
            // Đời sống
            [
                'category_id'  => $catIds['doi-song'],
                'title'        => 'Bí quyết sống thọ từ "vùng xanh" Okinawa: Ăn ít, vận động nhiều và tìm thấy ikigai',
                'slug'         => 'bi-quyet-song-tho-okinawa-ikigai',
                'excerpt'      => 'Khoa học đã giải mã bí quyết trường thọ của người dân Okinawa - hòn đảo có mật độ người trăm tuổi cao nhất thế giới.',
                'content'      => '<p>Okinawa, Nhật Bản được biết đến là một trong năm "vùng xanh" (Blue Zone) trên thế giới - nơi người dân sống lâu nhất và khỏe mạnh nhất. Với tỷ lệ người trên 100 tuổi cao gấp 4 lần so với Mỹ, Okinawa đã thu hút sự chú ý của các nhà khoa học trên toàn cầu.</p><h2>Ikigai - Lý do để thức dậy mỗi sáng</h2><p>Một trong những yếu tố quan trọng nhất của người Okinawa là khái niệm "ikigai" - tạm dịch là "lý do sống". Người Okinawa luôn tìm thấy mục đích sống qua việc làm vườn, nấu ăn, hay chăm sóc gia đình.</p>',
                'image'        => 'https://picsum.photos/seed/life1/800/450',
                'author'       => 'Bác sĩ Nguyễn Văn Khoa',
                'tags'         => 'sức khỏe, trường thọ, lối sống, Nhật Bản',
                'views'        => 12600,
                'is_featured'  => true,
                'published_at' => Carbon::now()->subHours(7),
            ],
            [
                'category_id'  => $catIds['doi-song'],
                'title'        => '5 điểm du lịch Việt Nam đẹp nhất mùa hè 2025: Thiên đường nhiệt đới chưa bị khám phá',
                'slug'         => '5-diem-du-lich-viet-nam-dep-mua-he-2025',
                'excerpt'      => 'Nếu bạn đang tìm kiếm điểm đến cho kỳ nghỉ hè 2025, hãy khám phá 5 thiên đường biển đảo tuyệt đẹp của Việt Nam vẫn còn hoang sơ và yên tĩnh.',
                'content'      => '<p>Việt Nam là một trong những quốc gia có đường bờ biển dài và đẹp nhất Đông Nam Á. Mùa hè 2025, hãy thử khám phá những điểm đến ít người biết nhưng cực kỳ tuyệt vời này.</p>',
                'image'        => 'https://picsum.photos/seed/life2/800/450',
                'author'       => 'Phóng viên Du lịch',
                'tags'         => 'du lịch, Việt Nam, biển đảo, mùa hè',
                'views'        => 8900,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(1),
            ],
            [
                'category_id'  => $catIds['doi-song'],
                'title'        => 'Cách chăm sóc sức khỏe tâm thần trong thời đại công nghệ số',
                'slug'         => 'cham-soc-suc-khoe-tam-than-thoi-dai-so',
                'excerpt'      => 'Chuyên gia tâm lý chia sẻ những phương pháp hiệu quả để bảo vệ sức khỏe tâm thần trong bối cảnh công nghệ ngày càng chi phối cuộc sống.',
                'content'      => '<p>Trong thời đại mà điện thoại thông minh và mạng xã hội trở thành một phần không thể thiếu của cuộc sống, vấn đề sức khỏe tâm thần ngày càng được quan tâm nhiều hơn.</p>',
                'image'        => 'https://picsum.photos/seed/life3/800/450',
                'author'       => 'TS. Tâm lý Trần Thị Phương',
                'tags'         => 'sức khỏe, tâm thần, công nghệ, lối sống',
                'views'        => 6780,
                'is_featured'  => false,
                'published_at' => Carbon::now()->subDays(2),
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
