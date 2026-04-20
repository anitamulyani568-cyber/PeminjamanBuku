<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seed sample books for demo and search testing.
     * Added book cover images using Picsum placeholder URLs.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'One Piece',
                'author' => 'Eiichiro Oda',
                'publisher' => 'Shueisha',
                'year' => 1997,
                'stock' => 10,
                'description' => 'One Piece adalah manga dan anime epik yang mengikuti petualangan Monkey D. Luffy, seorang pemuda yang bermimpi menjadi Raja Bajak Laut. Bersama kru Topi Jerami, ia mencari harta karun legendaris One Piece yang ditinggalkan oleh Raja Bajak Laut Gol D. Roger. Cerita ini penuh dengan pertempuran, persahabatan, dan eksplorasi dunia yang luas, mengeksplorasi tema kebebasan, impian, dan kekuatan persahabatan.',
                'image' => 'https://picsum.photos/seed/onepiece/300/400',
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'year' => 2005,
                'stock' => 5,
                'description' => 'Laskar Pelangi menceritakan kisah inspiratif tentang sepuluh anak-anak miskin di Belitung yang berjuang untuk mendapatkan pendidikan. Di bawah bimbingan guru yang luar biasa, mereka membentuk kelompok belajar yang disebut Laskar Pelangi. Buku ini mengangkat tema pendidikan, persahabatan, dan semangat pantang menyerah di tengah keterbatasan ekonomi dan sosial.',
                'image' => 'https://picsum.photos/seed/laskarpelangi/300/400',
            ],
            [
                'title' => 'Bumi',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'year' => 2014,
                'stock' => 7,
                'description' => 'Bumi adalah novel pertama dari seri Bumi Manusia karya Tere Liye. Cerita mengikuti Raib, seorang remaja yang menemukan dunia paralel setelah kecelakaan. Di dunia ini, ia bertemu dengan makhluk-makhluk aneh dan belajar tentang rahasia kehidupan. Buku ini mengeksplorasi tema persahabatan, cinta, dan pencarian identitas diri.',
                'image' => 'https://picsum.photos/seed/bumi/300/400',
            ],
            [
                'title' => 'Negeri 5 Menara',
                'author' => 'A. Fuadi',
                'publisher' => 'Gramedia Pustaka Utama',
                'year' => 2009,
                'stock' => 4,
                'description' => 'Negeri 5 Menara mengisahkan perjalanan Alif Fikri, seorang santri di Pondok Madani, yang berjuang untuk mewujudkan mimpinya menjadi insinyur. Buku ini menggambarkan kehidupan pesantren yang penuh disiplin, persahabatan, dan pembelajaran, sambil mengangkat tema pendidikan, mimpi besar, dan semangat juang.',
                'image' => 'https://picsum.photos/seed/negeri5menara/300/400',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Avery',
                'year' => 2018,
                'stock' => 6,
                'description' => 'Atomic Habits adalah panduan praktis untuk membangun kebiasaan baik dan menghilangkan kebiasaan buruk. James Clear menjelaskan bagaimana perubahan kecil yang dilakukan secara konsisten dapat menghasilkan perubahan besar dalam hidup. Buku ini menggunakan ilmu psikologi dan neuroscience untuk memberikan strategi yang mudah diikuti.',
                'image' => 'https://picsum.photos/seed/atomichabits/300/400',
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert T. Kiyosaki',
                'publisher' => 'Plata Publishing',
                'year' => 1997,
                'stock' => 3,
                'description' => 'Rich Dad Poor Dad adalah buku klasik tentang literasi finansial. Melalui cerita ayah kandung dan ayah teman, Robert Kiyosaki menjelaskan perbedaan pola pikir orang kaya dan orang miskin. Buku ini mengajarkan pentingnya pendidikan finansial, investasi, dan membangun aset untuk mencapai kebebasan finansial.',
                'image' => 'https://picsum.photos/seed/richdadpoordad/300/400',
            ],
            [
                'title' => 'Harry Potter and the Sorcerer\'s Stone',
                'author' => 'J.K. Rowling',
                'publisher' => 'Bloomsbury',
                'year' => 1997,
                'stock' => 8,
                'description' => 'Harry Potter and the Sorcerer\'s Stone adalah buku pertama dari seri Harry Potter. Cerita mengikuti Harry Potter, seorang anak yatim piatu yang menemukan bahwa ia adalah penyihir. Ia masuk ke Hogwarts School of Witchcraft and Wizardry, di mana ia belajar sihir, berteman, dan menghadapi ancaman dari Lord Voldemort.',
                'image' => 'https://picsum.photos/seed/harrypotter/300/400',
            ],
            [
                'title' => 'The Lean Startup',
                'author' => 'Eric Ries',
                'publisher' => 'Crown Business',
                'year' => 2011,
                'stock' => 2,
                'description' => 'The Lean Startup memperkenalkan metodologi Lean Startup untuk membangun bisnis. Eric Ries menekankan pentingnya eksperimen cepat, pembelajaran dari pelanggan, dan iterasi produk. Buku ini cocok untuk entrepreneur yang ingin membangun startup yang efisien dan inovatif.',
                'image' => 'https://picsum.photos/seed/leanstartup/300/400',
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Harvill Secker',
                'year' => 2011,
                'stock' => 4,
                'description' => 'Sapiens: A Brief History of Humankind adalah buku yang mengulas sejarah manusia dari zaman Homo sapiens muncul hingga era modern. Yuval Noah Harari menjelaskan bagaimana manusia berevolusi, membangun peradaban, dan menghadapi tantangan masa depan seperti teknologi dan lingkungan.',
                'image' => 'https://picsum.photos/seed/sapiens/300/400',
            ],
            [
                'title' => 'The Alchemist',
                'author' => 'Paulo Coelho',
                'publisher' => 'HarperCollins',
                'year' => 1988,
                'stock' => 5,
                'description' => 'The Alchemist mengikuti Santiago, seorang gembala muda yang bermimpi menemukan harta karun. Dalam perjalanannya, ia belajar tentang takdir, impian, dan bahasa alam semesta. Buku ini menginspirasi pembaca untuk mengejar mimpi dan mendengarkan hati.',
                'image' => 'https://picsum.photos/seed/alchemist/300/400',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'publisher' => 'J.B. Lippincott & Co.',
                'year' => 1960,
                'stock' => 3,
                'description' => 'To Kill a Mockingbird adalah novel klasik yang mengangkat isu rasial dan keadilan. Cerita dituturkan dari sudut pandang Scout Finch, anak perempuan yang belajar tentang empati dan moralitas melalui ayahnya yang membela seorang pria kulit hitam yang dituduh salah.',
                'image' => 'https://picsum.photos/seed/mockingbird/300/400',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'publisher' => 'Secker & Warburg',
                'year' => 1949,
                'stock' => 4,
                'description' => '1984 adalah distopia yang menggambarkan masyarakat totaliter di bawah pengawasan ketat. Winston Smith berjuang melawan rezim yang mengontrol pikiran dan sejarah. Buku ini memperingatkan tentang bahaya totalitarianisme dan hilangnya kebebasan individu.',
                'image' => 'https://picsum.photos/seed/1984/300/400',
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'publisher' => 'Charles Scribner\'s Sons',
                'year' => 1925,
                'stock' => 6,
                'description' => 'The Great Gatsby menceritakan Jay Gatsby, seorang miliuner misterius yang mengadakan pesta mewah untuk menarik perhatian Daisy Buchanan. Novel ini mengkritik American Dream dan dekadensi sosial di era Jazz Age.',
                'image' => 'https://picsum.photos/seed/gatsby/300/400',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'publisher' => 'T. Egerton',
                'year' => 1813,
                'stock' => 7,
                'description' => 'Pride and Prejudice mengikuti Elizabeth Bennet dan Mr. Darcy dalam perjalanan cinta yang penuh kesalahpahaman. Buku ini mengeksplorasi tema kelas sosial, pernikahan, dan stereotip gender di Inggris abad ke-19.',
                'image' => 'https://picsum.photos/seed/prideprejudice/300/400',
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'publisher' => 'Little, Brown and Company',
                'year' => 1951,
                'stock' => 5,
                'description' => 'The Catcher in the Rye dituturkan oleh Holden Caulfield, remaja yang merasa asing di dunia dewasa. Ia berjuang dengan identitas, kehilangan, dan hipokrisi sosial. Buku ini menjadi ikon literatur remaja.',
                'image' => 'https://picsum.photos/seed/catcherrye/300/400',
            ],
            [
                'title' => 'Lord of the Flies',
                'author' => 'William Golding',
                'publisher' => 'Faber & Faber',
                'year' => 1954,
                'stock' => 4,
                'description' => 'Lord of the Flies mengisahkan sekelompok anak laki-laki yang terdampar di pulau tanpa orang dewasa. Mereka berusaha membangun masyarakat, tapi akhirnya terjerumus ke dalam kekerasan dan barbarisme. Buku ini mengkritik sifat manusia.',
                'image' => 'https://picsum.photos/seed/lordflies/300/400',
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'publisher' => 'George Allen & Unwin',
                'year' => 1937,
                'stock' => 8,
                'description' => 'The Hobbit mengikuti Bilbo Baggins, seorang hobbit yang direkrut untuk petualangan bersama naga Smaug. Cerita ini penuh dengan makhluk fantasi, petualangan, dan tema keberanian serta persahabatan.',
                'image' => 'https://picsum.photos/seed/hobbit/300/400',
            ],
            [
                'title' => 'Fahrenheit 451',
                'author' => 'Ray Bradbury',
                'publisher' => 'Ballantine Books',
                'year' => 1953,
                'stock' => 3,
                'description' => 'Fahrenheit 451 menggambarkan masa depan di mana buku dilarang dan dibakar. Guy Montag, seorang fireman, mulai meragukan sistem dan mencari makna dalam literatur. Buku ini memperingatkan tentang bahaya sensor dan hilangnya pengetahuan.',
                'image' => 'https://picsum.photos/seed/fahrenheit451/300/400',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                $book
            );
        }
    }
}
