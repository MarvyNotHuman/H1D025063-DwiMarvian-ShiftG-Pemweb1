CREATE DATABASE IF NOT EXISTS modul_6;
USE modul_6;

CREATE TABLE IF NOT EXISTS posts (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100),
    konten VARCHAR(1000)
);
/*contoh insert
INSERT INTO Posts (judul, konten) VALUES
('Starlink is getting daytime data caps',
 'Starlink is introducing a new fair use policy for home internet customers in the US and Canada. Starting in December, users who go past 1TB of priority data in a month may see slower speeds during peak hours.\n\nPriority data is counted between 7AM and 11PM. After the cap is reached, the connection is moved to basic access for the rest of the billing cycle, which means lower priority when the network is busy.'),
('With Netflix''s ads tier, you never know what you''re going to get',
 'Netflix has launched a cheaper plan with ads at $6.99 per month. The trade-off is that viewers have to sit through advertisements while watching movies and TV shows.\n\nNetflix says the plan shows around 4 to 5 minutes of ads per hour. In practice, it is hard to predict when the ads will appear and how many will play before a show resumes.'),
('Elon Musk''s $7.99 Twitter Blue with verification is coming soon on iOS',
 'Twitter''s new Blue subscription with verification is priced at $7.99 and is said to be coming soon to iOS. It is not available to everyone yet, and the company says some users may see changes while it tests new features.\n\nAn updated app briefly showed a revamped notifications tab that highlighted tweets from verified users. That layout has since disappeared, and it went away after the app was closed and opened again.');
*/