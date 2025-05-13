-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 07:20 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `versesphere_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `image` varchar(500) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `password`, `image`, `status`) VALUES
(1, 'Benjamin Scott', '9195f873d1715b7575f88118db6dc42a91137874', 'Benjamin Scott.png', 'Active Now'),
(2, 'Sophia Martinez', '86e1d3bdc221331bba64e508b1df9d8c9382f219', 'Sophia Martinez.png', 'Active Now'),
(3, 'Ethan Clark', '2e8c0277e396fabf683e56c8b7fa7e6dad68c679', 'Ethan Clark.png', ''),
(4, 'Charlotte King', 'a09c727b76c26eecd467ae2a97db6a11240e2a7d', 'Charlotte King.png', ''),
(5, 'Jai Pandey', 'ab165cb90d19598f610a669dfe4798f4cd049a6a', 'Jai Pandey.png', 'Active Now'),
(6, 'Isabella Carter', '67f5b2d414d3cc4e9b5fcded1d75f39ec270323b', 'Isabella Carter.png', ''),
(7, 'Alexander Walker', '667e624fb37408ba37177b3807fafa63c5a8332a', 'Alexander Walker.png', ''),
(8, 'Ava Thompson', 'a8c97ea909919d6c4c818c1460fb9349eed14423', 'Ava Thompson.png', 'Active Now'),
(9, 'Daniel Lewis', '23a0538f53ccbf131a1f79874d3805ac4ed108fc', 'Daniel Lewis.png', 'Active Now'),
(10, 'Lily Perez', '1e2b6f89ce172829bd39fd1a0ea194b9617adc6d', 'Lily Perez.png', '');

-- --------------------------------------------------------

--
-- Table structure for table `admin_chats`
--

CREATE TABLE `admin_chats` (
  `chat_id` int(100) NOT NULL,
  `incoming_chat_id` varchar(300) NOT NULL,
  `outgoing_chat_id` varchar(300) NOT NULL,
  `chat` varchar(2000) NOT NULL,
  `chat_img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_chats`
--

INSERT INTO `admin_chats` (`chat_id`, `incoming_chat_id`, `outgoing_chat_id`, `chat`, `chat_img`) VALUES
(1, '2', '1', 'Hello', ''),
(2, '1', '2', '', '1746112617_discussion thumb.png');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(100) NOT NULL,
  `employee_id` int(100) NOT NULL,
  `profession` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `eligibility` varchar(10) NOT NULL,
  `documents` text NOT NULL,
  `other` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookmarks`
--

CREATE TABLE `bookmarks` (
  `bookmark_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `playlist_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `price` int(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `name`, `author`, `category`, `description`, `price`, `quantity`, `image`) VALUES
(3, 1, 'A Game of Thrones', 'George RR Martin', 'Fiction', '“A Game of Thrones” by George R.R. Martin is a gripping epic fantasy novel that weaves political intrigue, war, and complex characters in the Seven Kingdoms of Westeros. Noble families vie for power as ancient threats reawaken, setting the stage for betrayal, honor, and a brutal struggle for the Iron Throne.', 453, 2, 'A song of ice and fire.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `chat_id` int(100) NOT NULL,
  `incoming_chat_id` varchar(300) NOT NULL,
  `outgoing_chat_id` varchar(300) NOT NULL,
  `chat` varchar(2000) NOT NULL,
  `chat_img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`chat_id`, `incoming_chat_id`, `outgoing_chat_id`, `chat`, `chat_img`) VALUES
(1, '2', '1', 'Hello', ''),
(2, '2', '1', 'How are you', ''),
(3, '1', '2', 'Hi brother', ''),
(4, '1', '2', 'I am fine', ''),
(5, '1', '2', '', '1743262572_bgm3.jpg'),
(6, '2', '1', 'Thanks', ''),
(7, '2', '1', 'Again hello', ''),
(8, '2', '1', 'Hi again', ''),
(9, '2', '1', 'Again hello', ''),
(10, '2', '1', 'Again hello', ''),
(11, '1', '2', 'U are here', ''),
(12, '2', '1', 'Again hello', ''),
(13, '2', '1', 'Again hello', '');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(100) NOT NULL,
  `post_id` int(100) NOT NULL,
  `content_id` int(100) NOT NULL,
  `admin_id` int(100) NOT NULL,
  `employee_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `comment` varchar(1000) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `post_id`, `content_id`, `admin_id`, `employee_id`, `user_id`, `name`, `comment`, `date`) VALUES
(2, 1, 0, 0, 0, 1, 'Jai Pandey', 'Again', '2025-04-19'),
(3, 0, 1, 0, 1, 1, '', 'Nice Video', '2025-05-04'),
(4, 4, 0, 0, 0, 4, 'Sarah Johnson', 'Nice recommendation', '2025-05-13'),
(5, 5, 0, 0, 0, 5, 'Michael Anderson', 'I loved the original ones written by Frank Herbert, the sequels written by his sons is non canon to me', '2025-05-13'),
(6, 1, 0, 0, 0, 5, 'Michael Anderson', 'Cool', '2025-05-13'),
(7, 7, 0, 0, 0, 7, 'James Harris', 'Helpful', '2025-05-13');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `msg_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL,
  `platform` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`msg_id`, `user_id`, `name`, `email`, `number`, `message`, `platform`) VALUES
(1, 1, 'Jai Pandey', 'pandeyjai041003@gmail.com', '7982381240', 'Hello First message', 'Home Page');

-- --------------------------------------------------------

--
-- Table structure for table `contents`
--

CREATE TABLE `contents` (
  `content_id` int(100) NOT NULL,
  `employee_id` int(100) NOT NULL,
  `playlist_id` int(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `category` varchar(100) NOT NULL,
  `video` varchar(100) NOT NULL,
  `thumb` varchar(100) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contents`
--

INSERT INTO `contents` (`content_id`, `employee_id`, `playlist_id`, `title`, `description`, `category`, `video`, `thumb`, `date`, `status`) VALUES
(1, 1, 1, 'Discussion 01', 'Two people discussing fiction book', '', 'discussion.mp4', 'discussion thumb.png', '2025-04-24', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `profession` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `name`, `profession`, `email`, `password`, `image`) VALUES
(1, 'Oliver Brooks', 'Video Creators', 'oliverbrooks01@gmail.com', '49042c54de64a1e9bf0b33e00245660ef92dc7bd', 'Oliver Brooks.png'),
(2, 'Amelia Roberts', 'Video Creators', 'ameliaroberts01@gmail.com', 'da927b9b0aa93e489c21965e78286b6f922c070d', 'Amelia Roberts.png'),
(3, 'Jack Mitchell', 'Delivery Personnel', 'jackmitchell02@gmail.com', '5c874530bf05c1cfec3f6c4965625a91a2ae0841', 'Jack Mitchell.png'),
(4, 'Grace Evans', 'Delivery Personnel', 'graceevans02@gmail.com', 'b9b8f3404de24b6063cce6f8c927e8e4e56a0e4f', 'Grace Evans.png'),
(5, 'William Carter', 'Support Team', 'williamcarter03@gmail.com', '62a227110055c937d62b8012bdd0769564870fe2', 'William Carter.png'),
(6, 'Hannah Morgan', 'Support Team', 'hannahmorgan03@gmail.com', 'ae7e8cfb342fb709384bfd8bb8217c0b1f2f6255', 'Hannah Morgan.png'),
(7, 'Lucas Evans', 'Partner Managers', 'lucasevans04@gmail.com', 'f36faaea52d439d72e3d43304400787ea5208758', 'Lucas Evans.png'),
(8, 'Chloe Brooks', 'Partner Managers', 'chloebrooks04@gmail.com', '8e338d1c36d173dba11c9a6928fe02a445b39b12', 'Chloe Brooks.png'),
(9, 'Noah Parker', 'Moderators', 'noahparker05@gmail.com', 'd6f3e326f43f80f21f03806ae9240eeed6b908f0', 'Noah Parker.png'),
(10, 'Victoria Allen', 'Moderators', 'victoriaallen05@gmail.com', '62fe577db13fa2dfab66ac892614234f0889e433', 'Victoria Allen.png'),
(11, 'Daniel Cooper', '', 'danielcooper06@gmail.com', '1da2bd9ccdf8ae80142e154c163c8a1c5a994a0a', 'Daniel Cooper.png');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_id` int(100) NOT NULL,
  `profession` varchar(100) NOT NULL,
  `platform` varchar(100) NOT NULL,
  `min_salary` int(255) NOT NULL,
  `max_salary` int(255) NOT NULL,
  `day_counter` int(250) NOT NULL DEFAULT 0,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `place` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `shift` varchar(100) NOT NULL,
  `vacancy` int(100) NOT NULL,
  `requirements` varchar(500) NOT NULL,
  `qualifications` varchar(500) NOT NULL,
  `skills` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_id`, `profession`, `platform`, `min_salary`, `max_salary`, `day_counter`, `date`, `place`, `type`, `shift`, `vacancy`, `requirements`, `qualifications`, `skills`) VALUES
(1, 'Video Creators', 'BlogNexus', 20000, 30000, 34, '2025-03-31', 'Online', 'Part-Time', 'Day', 2, 'You know how to make video', 'You must be literate', 'You must know how to make videos');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `like_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `admin_id` int(100) NOT NULL,
  `employee_id` int(100) NOT NULL,
  `post_id` int(100) NOT NULL,
  `content_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`like_id`, `user_id`, `admin_id`, `employee_id`, `post_id`, `content_id`) VALUES
(1, 1, 0, 0, 2, 0),
(3, 4, 0, 0, 4, 0),
(4, 4, 0, 0, 3, 0),
(5, 5, 0, 0, 4, 0),
(6, 5, 0, 0, 5, 0),
(7, 6, 0, 0, 6, 0),
(8, 6, 0, 0, 1, 0),
(9, 7, 0, 0, 3, 0),
(10, 7, 0, 0, 7, 0),
(11, 7, 0, 0, 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(100) NOT NULL,
  `payment_order_id` varchar(30) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `playlists`
--

CREATE TABLE `playlists` (
  `playlist_id` int(100) NOT NULL,
  `employee_id` int(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `thumb` varchar(100) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `playlists`
--

INSERT INTO `playlists` (`playlist_id`, `employee_id`, `title`, `category`, `description`, `thumb`, `date`, `status`) VALUES
(1, 1, 'Discussions', 'Talks & Panels', 'People discussing about books', 'Playlist discussion thumb.png', '2025-04-24', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `admin_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` varchar(6500) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(500) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `admin_id`, `name`, `title`, `content`, `category`, `image`, `date`, `status`) VALUES
(1, 1, 0, 'John Doe', 'The Rise of Smart Glasses: Are We Ready for the Next Wearable Revolution?', 'In the ever-evolving world of technology, we’ve seen a significant transformation in wearable devices. What began with basic fitness trackers has now progressed to smartwatches that can handle calls, messages, navigation, and even health monitoring. But now, a new type of wearable is grabbing the spotlight — smart glasses. These futuristic eyewear devices could soon become the next must-have tech accessory.\r\nSmart glasses are designed to be more than just a visual aid. They integrate features like digital displays, built-in cameras, microphones, and sometimes even augmented reality (AR) overlays. Their purpose is to enhance the user\'s real-world experience by providing information, capturing moments, offering voice assistance, and handling communication — all while resting on your face.\r\nSeveral tech giants have already stepped into this space. Google was one of the first with its Google Glass, which, although not widely adopted, opened doors for innovation. Meta has partnered with Ray-Ban to create stylish smart glasses that can take photos, record videos, and answer calls, all while looking like a regular pair of shades. Apple is also rumored to be developing its own version of smart eyewear, possibly called Apple Vision Glasses, which is expected to offer seamless iOS integration and advanced AR capabilities. If successful, it could change the game just like the iPhone did back in 2007.\r\nSmart glasses are not just a novelty; they already serve practical purposes in various industries. In healthcare, surgeons use AR glasses to view patient vitals and procedural guides without looking away from the operating area. In logistics, warehouse staff use them to scan barcodes and receive real-time inventory updates. In the realm of remote work, smart glasses could bring more immersive experiences, making virtual meetings feel like face-to-face conversations.\r\nDespite the exciting potential, several challenges still exist. Privacy is one of the most pressing concerns, especially with glasses that include cameras and microphones. People may feel uncomfortable being recorded without their consent. Additionally, battery life remains a hurdle due to the compact size of the glasses. Affordability is another barrier, as most current smart glasses are priced well beyond the average consumer\'s budget. Finally, there\'s the question of social acceptance — wearing high-tech glasses in public still feels awkward or even invasive to some people.\r\nNevertheless, the future of smart glasses looks promising. As technology becomes smaller, faster, and more efficient, we can expect these glasses to become more practical, affordable, and accepted in society. With improved AR capabilities, better voice control, and tighter integration with mobile ecosystems, the idea of navigating your digital world hands-free may soon become a reality.\r\nThe future of wearable tech isn’t just on our wrists anymore — it might be sitting right on our noses.', 'technology and gadgets', 'glasses.jpg', '2025-04-19', 'active'),
(2, 0, 1, 'Benjamin Scott', 'Blogging Platform Guidelines', 'Dear users, we hope you\'re enjoying your experience on our blogging platform. This is a gentle reminder to all members to follow our updated posting guidelines to maintain the quality and integrity of our community. All blog posts must be original, well-structured, and relevant to the selected category. Plagiarized content, spam links, and promotional posts without prior approval will be removed immediately. Kindly avoid using offensive language, and respect the opinions of fellow writers and readers in the comment sections. Before publishing, please ensure your post includes a clear title, proper formatting, and at least one relevant image if possible. For better visibility, use appropriate tags and short descriptions. Admins will be reviewing content regularly, and repeated violations may lead to content removal or account restrictions. Let’s work together to build a supportive, informative, and creative space for all. Thank you for being a valued part of our community.', 'Notice', 'notice.jpg', '2025-04-19', 'active'),
(3, 2, 0, 'Emily Davis', 'The Power of Small Habits: Building a Better You One Step at a Time', 'Personal development is often viewed as a massive undertaking — something that requires dramatic changes, major goals, or intense motivation. But in reality, the most effective growth doesn&#39;t come from overnight transformations. It comes from small, consistent habits that slowly but surely shape who we are.\r\nHabits are the invisible architecture of daily life. From the moment we wake up to the moment we go to bed, we are guided by routines that we may not even consciously notice. These habits, whether good or bad, compound over time and have a powerful impact on our productivity, mindset, and overall well-being.\r\nOne of the biggest mistakes people make when trying to improve themselves is setting unrealistic goals. For example, deciding to wake up at 5 a.m., hit the gym, meditate, and read a book — all in one week — sounds great on paper but is rarely sustainable. A more effective approach is to focus on just one or two small but meaningful habits and commit to them daily. Over time, these habits become automatic, and new ones can be added more easily.\r\nTake journaling, for instance. Spending just five minutes each evening to reflect on your day, jot down three things you&#39;re grateful for, or set intentions for tomorrow can significantly improve mental clarity and emotional well-being. Similarly, dedicating ten minutes a day to read a book on personal growth can introduce new ideas and spark inspiration, without feeling like a chore.\r\nAnother underrated habit is learning to say no. As simple as it sounds, setting boundaries and protecting your time is a powerful act of self-respect. It allows you to focus on what truly matters and prevents burnout, which is often a result of saying yes to everything and everyone.\r\nThe beauty of small habits is that they’re easy to start and hard to ignore. You don’t need to wait for Monday, a new month, or the new year. You can begin today by drinking an extra glass of water, walking for ten minutes, or putting your phone away before bed. Each of these tiny actions may seem insignificant on their own, but over weeks and months, they create real and lasting change.\r\nIn the journey of personal development, remember that progress is more important than perfection. Growth isn’t about being the best overnight — it’s about being better than you were yesterday. And often, all it takes is one small habit at a time.', 'personal development', 'develop.jpeg', '2025-05-13', 'active'),
(4, 3, 0, 'David Roberts', 'Listening to Your Body: The Forgotten Key to True Wellness', 'In the fast-paced world we live in, health and wellness are often reduced to numbers — steps counted, calories burned, hours slept. While these metrics can be helpful, they can also distract us from one of the most powerful tools we have for maintaining our well-being: simply listening to our bodies.\r\nOur bodies are constantly sending us signals — whether it&#39;s fatigue, hunger, tension, or pain — yet many of us have been conditioned to ignore them. We push through exhaustion with caffeine, skip meals because of busy schedules, and brush off stress as a normal part of life. Over time, this disconnection can lead to burnout, chronic illness, and emotional imbalance.\r\nTrue wellness starts when we begin to pay attention. Feeling tired after lunch? Maybe your body is signaling poor sleep quality or a diet imbalance. Constant headaches? It could be dehydration, screen fatigue, or underlying stress. Rather than masking symptoms, taking a few moments each day to check in with how your body feels can guide you to more informed and compassionate self-care.\r\nSimple practices can help rebuild this connection. For example, mindful eating — chewing slowly, savoring flavors, and stopping when full — can improve digestion and help prevent overeating. Gentle stretching or yoga in the morning can reveal tight or tense areas, often linked to stress or posture. Even ten minutes of deep breathing or quiet reflection can reduce anxiety and improve focus, reminding us that wellness isn&#39;t just physical — it’s mental and emotional too.\r\nIt’s also important to remember that health isn’t a one-size-fits-all concept. What works for someone else might not work for you, and that’s okay. Whether it’s choosing foods that fuel your body, finding a movement routine you enjoy, or prioritizing rest when needed — wellness should be personalized, flexible, and forgiving.\r\nUltimately, your body is your best guide. When you learn to trust it, care for it, and respond to its needs, health becomes more than a goal — it becomes a lifestyle. You don’t need perfection to feel well; you need awareness, consistency, and a little kindness toward yourself every day.', 'health and wellness', 'health.png', '2025-05-13', 'active'),
(5, 4, 0, 'Sarah Johnson', 'Book Review: Dune by Frank Herbert – A Sci-Fi Epic Ahead of Its Time', 'Few books in science fiction have left as lasting an impact as Dune by Frank Herbert. First published in 1965, this monumental novel not only redefined the genre but also created a complex universe filled with political intrigue, environmental philosophy, and deep spiritual questions. It’s not just a story — it’s a layered exploration of power, identity, and survival that remains incredibly relevant today.\r\nAt its core, Dune follows the journey of Paul Atreides, the young heir of House Atreides, who is thrust into a deadly political trap when his family takes control of the desert planet Arrakis — the only source of the universe’s most valuable substance: the spice melange. As Paul navigates betrayal, war, and destiny, he begins to evolve into something far greater than a political leader — a messianic figure with powers beyond human understanding.\r\nWhat sets Dune apart from other science fiction novels is its world-building. Herbert constructs an entire galaxy with its own religions, languages, factions, and ecological systems. The desert planet of Arrakis is as much a character as any human in the story — a harsh, unforgiving landscape that mirrors the political brutality of the universe. The Fremen, the native people of Arrakis, are richly developed and offer profound insights into adaptation, resilience, and the human spirit.\r\nThe novel is also deeply philosophical. Herbert challenges readers to think about topics like resource exploitation, religious manipulation, and the dangers of charismatic leaders. Paul&#39;s rise to power is both thrilling and troubling, forcing readers to question the cost of heroism and prophecy. Unlike typical science fiction protagonists, Paul is not purely good or evil — his journey is morally complex and open to interpretation.\r\nThat said, Dune can be a dense and demanding read, especially for newcomers to science fiction. The terminology, political structures, and inner monologues require patience and attention. But for those who are willing to invest the time, the rewards are immense. Every chapter adds a new layer to the story, revealing deeper truths about humanity and the systems we create.\r\nIn conclusion, Dune is more than just a science fiction novel — it’s a literary achievement that challenges, inspires, and captivates. Whether you&#39;re a longtime sci-fi fan or a newcomer to the genre, Frank Herbert’s masterpiece deserves a place on your bookshelf. It’s a story that grows richer with every reading and leaves you pondering long after you’ve turned the final page.', 'book reviews and recommendations', 'Dune.jpg', '2025-05-13', 'active'),
(6, 5, 0, 'Michael Anderson', 'Mastering the Art of Studying: Simple Tips for Smarter Learning', 'In today&#39;s fast-paced academic world, students are often overwhelmed by heavy workloads, tight deadlines, and constant pressure to perform. But studying doesn’t have to be stressful or chaotic. With the right techniques and mindset, learning can become more effective, manageable, and even enjoyable. Success in education is not just about working harder — it’s about studying smarter.\r\nOne of the most powerful study strategies is active learning. Instead of passively rereading notes or textbooks, try engaging with the material through questioning, summarizing, and teaching the concept to someone else. Explaining a topic in your own words is a strong indicator that you truly understand it. Flashcards, mind maps, and practice tests are all great tools to boost retention and reinforce key ideas.\r\nAnother essential habit is setting a structured study schedule. Cramming the night before an exam is not only stressful but also ineffective. Instead, break your study sessions into small, focused blocks of time using techniques like the Pomodoro Method — 25 minutes of deep focus followed by a 5-minute break. This keeps your brain fresh and helps you stay consistent over the long term.\r\nDon’t underestimate the power of your study environment. A cluttered, noisy, or distracting space can seriously affect your focus and productivity. Try to create a clean, quiet area dedicated to studying, and keep your phone or social media apps away during sessions. Background music or white noise may help some people, but be mindful of what works best for your concentration.\r\nSelf-care and balance also play a huge role in academic success. A tired or stressed brain struggles to learn. Make sure to get enough sleep, eat nutritious meals, and stay physically active. Even short walks or stretching between study sessions can improve circulation and help you recharge mentally. Remember, your brain needs rest to retain information and make connections.\r\nFinally, stay positive and be kind to yourself. Not every study session will be perfect, and that’s okay. What matters is progress and consistency. Celebrate small wins — finishing a chapter, understanding a tough concept, or sticking to your schedule. Over time, these small victories build momentum and confidence in your learning journey.\r\nIn conclusion, effective studying isn’t about spending more hours with your books — it’s about using your time wisely, staying organized, and taking care of your mind and body. With the right strategies and mindset, anyone can improve their study habits and reach their academic goals.', 'education and study tips', 'study.jpg', '2025-05-13', 'active'),
(7, 6, 0, 'Jessica Wilson', 'Investing for Beginners: How to Make Your Money Work for You', 'When it comes to building wealth and achieving long-term financial freedom, one of the smartest decisions you can make is learning how to invest. While saving money in a bank account is important for emergencies, investing allows your money to grow over time, potentially beating inflation and creating opportunities for future goals like buying a home, retiring comfortably, or starting a business.\r\nMany beginners feel overwhelmed by the world of investing — with its complex terms, fluctuating markets, and endless options. But the truth is, you don’t need to be a financial expert to start. In fact, the most successful investors often follow simple, consistent strategies rather than chasing quick profits or trying to &#34;time the market.&#34;\r\nA great place to start is with index funds or exchange-traded funds (ETFs). These are low-cost investment vehicles that track major stock market indexes like the S&P 500. By investing in them, you’re essentially buying a small piece of hundreds of companies at once, spreading out your risk and increasing your chances of long-term gains. They’re ideal for beginners because they’re diversified and require little active management.\r\nAnother key principle in investing is compounding — the concept of earning returns not just on your initial investment but also on the profits your investment generates over time. The earlier you start, even with small amounts, the more powerful compounding becomes. For example, investing ₹5,000 a month from age 25 can lead to significantly more wealth than starting with ₹10,000 a month at age 35, thanks to the extra years of growth.\r\nIt’s also important to have a clear understanding of your risk tolerance. Not all investments are created equal — stocks tend to offer higher returns but come with greater volatility, while bonds and fixed deposits are more stable but grow slower. Your investment choices should reflect your personal goals, time horizon, and comfort with risk. A young investor saving for retirement may afford to take more risks than someone planning to buy a house in two years.\r\nLastly, avoid the trap of emotional decision-making. Markets will rise and fall, but long-term success comes from staying disciplined, avoiding panic selling, and regularly reviewing your portfolio. If needed, seek advice from trusted financial advisors, but always take the time to educate yourself — it’s your money, after all.\r\nIn conclusion, investing doesn’t have to be complicated or scary. With patience, discipline, and a willingness to learn, you can take control of your financial future and let your money work as hard as you do.', 'finance and investment', 'money.jpg', '2025-05-13', 'active'),
(8, 7, 0, 'James Harris', 'Finding Joy in the Everyday: Embracing a Mindful Lifestyle', 'In a world that often glorifies busyness and hustle, we sometimes overlook the beauty of ordinary moments. A mindful lifestyle isn’t about perfection or grand achievements — it’s about learning to appreciate the small details of daily life and creating habits that nourish your body, mind, and soul.\r\nMany people wait for weekends, vacations, or major milestones to feel fulfilled. But real joy can often be found in the routine — a morning cup of tea, the sunlight filtering through your window, a short walk after lunch, or even the peaceful silence before bedtime. These moments, though simple, have the power to ground us and make life feel more meaningful.\r\nCreating a fulfilling daily routine doesn&#39;t have to be complicated. Start by identifying what truly makes you feel good. It could be journaling in the morning, cooking a healthy breakfast, stretching for ten minutes, or reading a few pages of a good book. Incorporating even a few minutes of intentional activity into your day can dramatically shift your mood and productivity.\r\nAnother key part of a mindful lifestyle is decluttering — not just your space, but your time and thoughts as well. Social media, constant notifications, and over-packed schedules leave little room for reflection and rest. Try unplugging for a few hours each day, organizing your living area, or saying no to things that don’t align with your priorities. You’ll be surprised at how freeing it feels.\r\nMost importantly, learn to be kind to yourself. Daily life is rarely perfect, and some days will feel heavier than others. Instead of pushing through, pause and check in with how you&#39;re feeling. Rest when needed, speak to a friend, or take a deep breath — because self-care isn&#39;t selfish, it&#39;s essential.\r\nIn conclusion, a better lifestyle doesn&#39;t come from expensive routines or strict schedules. It comes from being present, making small conscious choices, and finding peace in the flow of everyday life. When you slow down and start appreciating the now, life begins to feel a lot richer.', 'lifestyle and daily life', 'lifestyle.jpg', '2025-05-13', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `price` int(100) DEFAULT NULL,
  `book` text DEFAULT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `author`, `category`, `description`, `price`, `book`, `image`) VALUES
(1, 'Fire and Blood', 'George RR Martin', 'Fiction', 'Fire and Blood by George R.R. Martin is a historical chronicle of House Targaryen, set 300 years before A Game of Thrones. It explores the rise, reigns, and rivalries of Targaryen kings, filled with conquest, dragons, betrayals, and political intrigue, shaping the foundation of Westeros’ fiery legacy.', 0, 'book sample.pdf', 'Firenblood.jpg'),
(2, 'A Game of Thrones', 'George RR Martin', 'Fiction', '“A Game of Thrones” by George R.R. Martin is a gripping epic fantasy novel that weaves political intrigue, war, and complex characters in the Seven Kingdoms of Westeros. Noble families vie for power as ancient threats reawaken, setting the stage for betrayal, honor, and a brutal struggle for the Iron Throne.', 453, NULL, 'A song of ice and fire.jpeg'),
(3, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Non-Fiction', 'Explores the history of humankind, from primitive species to modern society. Harari connects biology, history, and culture to explain how Homo sapiens became the dominant species.', 413, NULL, 'Sapiens.jpg'),
(4, 'The Immortal Life of Henrietta Lacks', 'Rebecca Skloot', 'Non-Fiction', 'Reveals the story of Henrietta Lacks, whose cancer cells were taken without consent, leading to groundbreaking medical advances. Blends science and the ethics of race, class, and consent.', 0, 'book sample.pdf', 'Henrietta Lacks.jpg'),
(5, 'The Diary of a Young Girl', 'Anne Frank', 'Biographies & Memoirs', 'A Jewish teenager’s diary while hiding from Nazis in World War II. Anne’s reflections capture the fear, hope, and resilience of a young girl facing unimaginable circumstances.', 129, NULL, 'Anne Frank.jpg'),
(6, 'Becoming', 'Michelle Obama', 'Biographies & Memoirs', 'The former First Lady shares her journey from Chicago\'s South Side to the White House, offering insights into her family, values, and experiences with race, politics, and identity.', 0, 'book sample.pdf', 'Becoming.jpg'),
(7, 'How to Win Friends and Influence People', 'Dale Carnegie', 'Self-Help & Personal Development', 'A timeless guide on effective communication, persuasion, and leadership. Offers principles for winning people over, building relationships, and advancing both personal and professional goals.', 171, NULL, 'Dale Carnegie.jpg'),
(8, 'Atomic Habits', 'James Clear', 'Self-Help & Personal Development', 'Explains how tiny, consistent changes lead to remarkable results. Clear offers practical strategies for building good habits, breaking bad ones, and mastering the art of continuous self-improvement.', 0, 'book sample.pdf', 'Atomic Habits.jpg'),
(9, 'A People\'s History of the United States', 'Howard Zinn', 'Educational & Academic', 'Presents American history through the eyes of marginalized groups rather than political leaders, challenging conventional narratives and highlighting social struggles and grassroots activism.', 784, NULL, 'Howard Zinn.jpg'),
(10, 'The Elements of Style', 'Strunk and White', 'Educational & Academic', 'A concise guide to clear, effective writing. Offers rules of usage, principles of composition, and common errors, making it a must-read for students and writers.', 0, 'book sample.pdf', 'The Elements of Style.jpg'),
(11, 'A Brief History of Time', 'Stephen Hawking', 'Science & Technology', 'Simplifies complex concepts like black holes, time, and the universe’s origins. Hawking makes cosmology accessible, inspiring curiosity about the nature of space and reality.', 319, NULL, 'A Brief History of Time.jpg'),
(12, 'The Gene', 'Siddhartha Mukherjee', 'Science & Technology', 'Traces the history and science of genetics, from Mendel to CRISPR. Mukherjee weaves in personal stories and ethical dilemmas about our power to manipulate life.', 0, 'book sample.pdf', 'The Gene.jpg'),
(13, 'Guns, Germs, and Steel', 'Jared Diamond', 'Historical & Cultural', 'Explores how geography, environment, and biology shaped civilizations\' fates, explaining global inequalities without racial theories. A broad, compelling look at human history.', 489, NULL, 'Jared Diamond.jpg'),
(14, 'The Silk Roads', 'Peter Frankopan', 'Historical & Cultural', 'Reframes world history around the trade routes connecting East and West. Highlights the cultural, economic, and political exchanges that shaped civilizations.', 0, 'book sample.pdf', 'The Silk Roads.jpg'),
(15, 'The Lord of the Rings', 'J.R.R. Tolkien', 'Fantasy & Science Fiction', 'An epic quest through Middle-earth to destroy a powerful ring. Tolkien’s richly built world and timeless battle between good and evil set the gold standard for fantasy.', 2778, NULL, 'The Lord of the Rings.jpg'),
(16, 'Dune', 'Frank Herbert', 'Fantasy & Science Fiction', 'Set on desert planet Arrakis, Dune mixes politics, religion, and ecology in a fight over control of a valuable resource. A seminal work in science fiction.', 0, 'book sample.pdf', 'Dune.jpg'),
(17, 'The Da Vinci Code', 'Dan Brown', 'Mystery & Thriller', 'Harvard symbologist Robert Langdon unravels secret codes and conspiracies tied to Christianity. A fast-paced thriller blending art, history, and suspense.', 314, NULL, 'The Da Vinci Code.jpg'),
(18, 'Gone Girl', 'Gillian Flynn', 'Mystery & Thriller', 'A psychological thriller about a marriage gone wrong. When Amy disappears, suspicion falls on her husband Nick, revealing layers of deceit and manipulation.', 0, 'book sample.pdf', 'Gone Girl.jpg'),
(19, 'Pride and Prejudice', 'Jane Austen', 'Romance', 'Elizabeth Bennet navigates love and society in 19th-century England. Austen’s wit and sharp social commentary make this classic a beloved romantic and literary work.', 179, NULL, 'Pride and Prejudice.jpg'),
(20, 'The Notebook', 'Nicholas Sparks', 'Romance', 'A heartwarming love story about Noah and Allie, whose romance spans decades. Themes of enduring love and memory make it a modern classic.', 0, 'book sample.pdf', 'The Notebook.jpg'),
(21, 'Harry Potter and the Sorcerer’s Stone', 'J.K. Rowling', 'Children’s Books', 'Harry discovers he’s a wizard and attends Hogwarts, where he finds friendship, magic, and danger. The series’ beginning sparked a global phenomenon.', 308, NULL, 'Harry Potter.jpg'),
(22, 'Charlotte\'s Web', 'E.B. White', 'Children’s Books', 'A pig named Wilbur is saved from slaughter by his spider friend, Charlotte. A touching story of friendship, life, and death for young readers.', 0, 'book sample.pdf', 'Charlotte\'s Web.jpg'),
(23, 'Watchmen', 'Alan Moore', 'Comics & Graphic Novels', 'A dark, complex take on superheroes in a world on the brink of nuclear war. Deconstructs heroism, morality, and power in graphic novel form.', 1893, NULL, 'Watchmen.jpg'),
(24, 'Maus', 'Art Spiegelman', 'Comics & Graphic Novels', 'A Pulitzer Prize-winning graphic novel depicting the Holocaust, with Jews as mice and Nazis as cats. A powerful memoir blending history and family narrative.', 0, 'book sample.pdf', 'Maus.jpg'),
(25, 'The Waste Land and Other Poems', 'T.S. Eliot', 'Poetry & Literature', 'Modernist poetry exploring themes of despair, fragmentation, and cultural decay. The Waste Land remains a landmark work in 20th-century literature.', 872, NULL, 'T.S. Eliot.jpg'),
(26, 'Leaves of Grass', 'Walt Whitman', 'Poetry & Literature', 'Celebrates America, nature, and the self with free verse. Whitman’s poetic masterpiece broke conventions and inspired generations with its expansive vision.', 0, 'book sample.pdf', 'Leaves of Grass.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `platform` varchar(100) NOT NULL,
  `rating` varchar(1) NOT NULL,
  `description` varchar(500) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `platform`, `rating`, `description`, `date`) VALUES
(1, 1, 'Home Page', '3', 'Good platform', '2025-04-16'),
(2, 1, 'Store', '4', 'The Book Store Website offers a seamless shopping experience with an intuitive design, fast loading pages, and secure checkout.\r\n', '2025-04-19'),
(3, 2, 'Store', '4', 'Its diverse book collection, user-friendly interface, and reliable service make it a go-to platform for readers.', '2025-04-21'),
(4, 2, 'Home Page', '4', 'Useful platform', '2025-05-13'),
(5, 3, 'Home Page', '5', 'Best Website. Books, Blogs, Videos in one place', '2025-05-13'),
(6, 4, 'Home Page', '2', 'Nice platform. Could be better', '2025-05-13'),
(7, 3, 'Store', '5', 'Excellent customer support and smooth navigation further enhance the overall satisfaction.', '2025-05-13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `image` varchar(200) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `image`, `status`) VALUES
(1, 'John Doe', 'johndoe01@gmail.com', 'dd01903921ea24941c26a48f2cec24e0bb0e8cc7', 'John Doe.png', 'Active Now'),
(2, 'Emily Davis', 'emilydavis01@gmail.com', '551220deeb362077f5df356bdebaf94f34f93f0c', 'Emily Davis.png', 'Active Now'),
(3, 'David Roberts', 'davidroberts02@gmail.com', 'a5b1d7e217aa227d5b2b8a84920780cf637960e2', 'David Roberts.png', 'Active Now'),
(4, 'Sarah Johnson', 'sarahjohnson02@gmail.com', '7c9fe6831f52e30e0ede4f8c54fd9bba673e8d8b', 'Sarah Johnson.png', 'Active Now'),
(5, 'Michael Anderson', 'michaelanderson03@gmail.com', '9f6bf828c80134b8d3e07b058045fba6acd4e9ac', 'Michael Anderson.png', ''),
(6, 'Jessica Wilson', 'jessicawilson03@gmail.com', 'e0837d45b42d05c84938a39fde34641ff3bc328d', 'Jessica Wilson.png', ''),
(7, 'James Harris', 'jamesharris04@gmail.com', '70b8dcb93382715a55ce5f2a8356ef5636a2d2da', 'James Harris.png', ''),
(8, 'Megan Lee', 'meganlee04@gmail.com', 'a6990ed96e2c5acac92acdcc3f83ba4e2893ad76', 'Megan Lee.png', 'Active Now'),
(9, 'Chris Turner', 'christurner05@gmail.com', '0477d720adf7c715b04850723531a5fb1bc5334b', 'Chris Turner.png', ''),
(10, 'Olivia Brown', 'oliviabrown05@gmail.com', '7cb3f42379df52fb7c22a44c27399c3177bd99d2', 'Olivia Brown.png', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `admin_chats`
--
ALTER TABLE `admin_chats`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`);

--
-- Indexes for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`bookmark_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`msg_id`);

--
-- Indexes for table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`content_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`like_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `playlists`
--
ALTER TABLE `playlists`
  ADD PRIMARY KEY (`playlist_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `admin_chats`
--
ALTER TABLE `admin_chats`
  MODIFY `chat_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `bookmark_id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `chat_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `msg_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contents`
--
ALTER TABLE `contents`
  MODIFY `content_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `like_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `playlists`
--
ALTER TABLE `playlists`
  MODIFY `playlist_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
