<?php
/**
 * Music Seeder
 * Seeds sample song lyrics data into the database
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/utils/Database.php';

$db = Database::getInstance()->getConnection();

// Sample songs with lyrics
$songs = [
    [
        'title' => 'Bohemian Rhapsody',
        'artist' => 'Queen',
        'album' => 'A Night at the Opera',
        'genre' => 'Rock',
        'status' => 'published',
        'lyrics' => "Is this the real life? Is this just fantasy?
Caught in a landslide, no escape from reality
Open your eyes, look up to the skies and see
I'm just a poor boy, I need no sympathy
Because I'm easy come, easy go
Little high, little low
Any way the wind blows doesn't really matter to me, to me

Mama, just killed a man
Put a gun against his head, pulled my trigger, now he's dead
Mama, life had just begun
But now I've gone and thrown it all away

Mama, ooh, didn't mean to make you cry
If I'm not back again this time tomorrow
Carry on, carry on as if nothing really matters"
    ],
    [
        'title' => 'Imagine',
        'artist' => 'John Lennon',
        'album' => 'Imagine',
        'genre' => 'Pop',
        'status' => 'published',
        'lyrics' => "Imagine there's no heaven
It's easy if you try
No hell below us
Above us only sky
Imagine all the people
Living for today

Imagine there's no countries
It isn't hard to do
Nothing to kill or die for
And no religion, too
Imagine all the people
Living life in peace

You may say I'm a dreamer
But I'm not the only one
I hope someday you'll join us
And the world will be as one"
    ],
    [
        'title' => 'Hotel California',
        'artist' => 'Eagles',
        'album' => 'Hotel California',
        'genre' => 'Rock',
        'status' => 'published',
        'lyrics' => "On a dark desert highway, cool wind in my hair
Warm smell of colitas, rising up through the air
Up ahead in the distance, I saw a shimmering light
My head grew heavy and my sight grew dim
I had to stop for the night

There she stood in the doorway
I heard the mission bell
And I was thinking to myself
'This could be Heaven or this could be Hell'
Then she lit up a candle and she showed me the way
There were voices down the corridor
I thought I heard them say

Welcome to the Hotel California
Such a lovely place (Such a lovely place)
Such a lovely face
Plenty of room at the Hotel California
Any time of year (Any time of year)
You can find it here"
    ],
    [
        'title' => 'Blinding Lights',
        'artist' => 'The Weeknd',
        'album' => 'After Hours',
        'genre' => 'Pop',
        'status' => 'published',
        'lyrics' => "I've been tryna call
I've been on my own for long enough
Maybe you can show me how to love, maybe
I'm going through withdrawals
You don't even have to do too much
You can turn me on with just a touch, baby

I look around and Sin City's cold and empty (oh)
No one's around to judge me (oh)
I can't see clearly when you're gone

I said, ooh, I'm blinded by the lights
No, I can't sleep until I feel your touch
I said, ooh, I'm drowning in the night
Oh, when I'm like this, you're the one I trust"
    ],
    [
        'title' => 'Shape of You',
        'artist' => 'Ed Sheeran',
        'album' => '÷ (Divide)',
        'genre' => 'Pop',
        'status' => 'published',
        'lyrics' => "The club isn't the best place to find a lover
So the bar is where I go
Me and my friends at the table doing shots
Drinking fast and then we talk slow
And you come over and start up a conversation with just me
And trust me I'll give it a chance now

Take my hand, stop, put Van the Man on the jukebox
And then we start to dance, and now I'm singing like

Girl, you know I want your love
Your love was handmade for somebody like me
Come on now, follow my lead
I may be crazy, don't mind me
Say, boy, let's not talk too much
Grab on my waist and put that body on me
Come on now, follow my lead
Come, come on now, follow my lead"
    ],
    [
        'title' => 'Stairway to Heaven',
        'artist' => 'Led Zeppelin',
        'album' => 'Led Zeppelin IV',
        'genre' => 'Rock',
        'status' => 'draft',
        'lyrics' => "There's a lady who's sure all that glitters is gold
And she's buying a stairway to heaven
When she gets there she knows, if the stores are all closed
With a word she can get what she came for
Ooh, ooh, and she's buying a stairway to heaven

There's a sign on the wall but she wants to be sure
'Cause you know sometimes words have two meanings
In a tree by the brook, there's a songbird who sings
Sometimes all of our thoughts are misgiven

Ooh, it makes me wonder
Ooh, it makes me wonder"
    ]
];

// Insert songs
$stmt = $db->prepare("
    INSERT INTO musics (title, artist, album, genre, lyrics, status) 
    VALUES (:title, :artist, :album, :genre, :lyrics, :status)
    ON DUPLICATE KEY UPDATE 
        title = VALUES(title),
        artist = VALUES(artist),
        album = VALUES(album),
        genre = VALUES(genre),
        lyrics = VALUES(lyrics),
        status = VALUES(status)
");

$count = 0;
foreach ($songs as $song) {
    $stmt->execute($song);
    $count++;
}

echo "✓ Seeded $count songs\n";
