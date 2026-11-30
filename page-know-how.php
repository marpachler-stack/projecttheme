<?php
/**
 * Template Name: Know How
 */

$resources = [
  'intro' => [
    ['Roll20 – D&D Beginner Guide', 'https://pages.roll20.net/dnd/'],
    ['D&D Compendium – Beginner Guides', 'https://www.dnd-compendium.com/player-guides/newbie-guides'],
    ['D&D Beyond – Basic Rules', 'https://dnd-support.wizards.com/hc/en-us/articles/360037348231-Dungeons-Dragons-5th-Edition-Rules-Questions'],
  ],
  'classes' => [
    ['D&D Beyond – Character Classes', 'https://www.dndbeyond.com/classes'],
    ['D&D 101: A Quick Breakdown of Classes', 'https://www.dndbeyond.com/posts/1047-d-d-101-a-quick-breakdown-of-classes-in-dungeons'],
    ['2024 Wikidot Classes', 'https://dnd2024.wikidot.com/class%3Aall'],
  ],
  'races' => [
    ['D&D 2014 Wikidot — Races', 'https://dnd5e.wikidot.com/lineage:races'],
    ['D&D Beyond — The 10 Species in the 2024 Player\'s Handbook', 'https://www.dndbeyond.com/posts/1783-the-10-species-in-the-2024-players-handbook'],
    ['Roll20 — Character Species', 'https://app.roll20.net/compendium/dnd5e/Rules%3ACharacter%20Species'],
  ],
  'combat' => [
    ['D&D Beyond – Combat Rules', 'https://www.dndbeyond.com/sources/dnd/br-2024/playing-the-game#Combat'],
    ['Roll20 – Combat Rules', 'https://roll20.net/compendium/dnd5e/Rules%3ACombat?expansion=32231'],
    ['D&D 2024 – Combat on Wikidot', 'https://dnd2024.wikidot.com/'],
  ],
  'roleplay' => [
    ['D&D Beyond – How to Play D&D', 'https://www.dndbeyond.com/en/how-to-play-dnd'],
    ['Roleplaying 101: Character Identity', 'https://www.dndbeyond.com/posts/426-roleplaying-101-character-identity'],
    ['Creating a Backstory for Your First D&D Character', 'https://www.dndbeyond.com/posts/1462-creating-a-backstory-for-your-first-d-d-character'],
  ],
];

$asset_base = get_theme_file_uri('/assets/images/know-how/');
$artwork = static function ($name, $alt = '') use ($asset_base) {
  $field = 'know_how_' . str_replace('-', '_', $name);
  $attachment_id = (int) get_post_meta(get_queried_object_id(), $field, true);
  $attributes = [
    'class' => 'know-how-art know-how-art--' . $name,
    'loading' => 'lazy',
    'decoding' => 'async',
  ];
  if ('' === $alt) {
    $attributes['alt'] = '';
  } elseif ('' === trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true))) {
    $attributes['alt'] = $alt;
  }

  $image = $attachment_id ? wp_get_attachment_image($attachment_id, 'full', false, $attributes) : '';
  if ($image) {
    echo $image;
    return;
  }

  ?>
  <img class="know-how-art know-how-art--<?php echo esc_attr($name); ?>"
    src="<?php echo esc_url($asset_base . $name . '.png'); ?>" alt="<?php echo esc_attr($alt); ?>"
    loading="lazy" decoding="async">
  <?php
};

$render_resources = static function ($topic) use ($resources) {
  ?>
  <div class="know-how-resources">
    <h3 class="know-how-paper">Links</h3>
    <ul>
      <?php foreach ($resources[$topic] as [$label, $url]) : ?>
        <li><a class="know-how-paper" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php
};

get_header(null, ['know_how' => true]);
?>

<main id="main" class="know-how">
  <section class="know-how-section know-how-intro" aria-labelledby="know-how-intro">
    <div class="know-how-paper know-how-panel">
      <h1 id="know-how-intro">What is DnD?</h1>
      <p class="know-how-lead">DnD is a Tabletop Role-Playing Game (TRPG): A collaborative fantasy game where players create individual heroes and a Dungeon Master (DM) narrates the world and guides the story.</p>
    </div>
    <div class="know-how-gallery">
      <?php
      $artwork('tabletop-party', 'Players gathered around a tabletop game');
      $artwork('tabletop-map', 'Miniatures on a tabletop battle map');
      $artwork('tabletop-setup', 'Dice and a Dungeon Master’s screen');
      ?>
    </div>
    <?php $render_resources('intro'); ?>
  </section>

  <section class="know-how-section know-how-classes" aria-labelledby="know-how-classes">
    <div class="know-how-paper know-how-panel">
      <h2 id="know-how-classes">Classes</h2>
      <p class="know-how-lead">In Dungeons &amp; Dragons (D&amp;D), your class defines what your character is good at, how they fight, and what special abilities they have.<br>Think of it as your character’s role and skill set.</p>
      <dl class="know-how-glossary">
        <div><dt>Barbarian</dt><dd>A fierce warrior who uses raw strength and rage.</dd></div>
        <div><dt>Bard</dt><dd>A performer who uses music, magic, and charm.</dd></div>
        <div><dt>Cleric</dt><dd>A holy warrior who uses divine magic to heal and protect.</dd></div>
        <div><dt>Druid</dt><dd>A nature mage who controls nature and can transform into animals.</dd></div>
        <div><dt>Fighter</dt><dd>A trained combatant who masters weapons and armor.</dd></div>
        <div><dt>Monk</dt><dd>A martial artist who fights with speed and discipline.</dd></div>
        <div><dt>Paladin</dt><dd>A holy warrior who combines combat skills with divine magic.</dd></div>
        <div><dt>Ranger</dt><dd>A skilled hunter who excels at tracking, survival, and ranged combat.</dd></div>
        <div><dt>Rogue</dt><dd>A sneaky expert in stealth, tricks, and precision attacks.</dd></div>
        <div><dt>Sorcerer</dt><dd>A spellcaster with innate magical power.</dd></div>
        <div><dt>Warlock</dt><dd>A spellcaster who gains magic through a pact with a powerful being.</dd></div>
        <div><dt>Wizard</dt><dd>A spellcaster who learns magic through study and knowledge.</dd></div>
      </dl>
      <p class="know-how-lead know-how-note">Remember:<br>Your class is different from your race/species!</p>
    </div>
    <?php $artwork('classes'); ?>
    <?php $render_resources('classes'); ?>
  </section>

  <section class="know-how-section know-how-races" aria-labelledby="know-how-races">
    <div class="know-how-paper know-how-panel">
      <h2 id="know-how-races">Races</h2>
      <p class="know-how-lead">In Dungeons &amp; Dragons (D&amp;D), your race (now often called species) determines what kind of fantasy being your character is. It influences your character's appearance, abilities, and sometimes special powers.<br>Think of it as WHAT your character is, while your class determines HOW your character plays.</p>
      <dl class="know-how-glossary">
        <div><dt>Human</dt><dd>Versatile and adaptable; good at many things.</dd></div>
        <div><dt>Elf</dt><dd>Graceful, long-lived, and often connected to magic.</dd></div>
        <div><dt>Dwarf</dt><dd>Tough, sturdy, and known for craftsmanship.</dd></div>
        <div><dt>Halfling</dt><dd>Small, nimble, and surprisingly lucky.</dd></div>
        <div><dt>Dragonborn</dt><dd>Dragon-like humanoids who can breathe elemental energy.</dd></div>
        <div><dt>Gnome</dt><dd>Small, clever, and often naturally magical.</dd></div>
        <div><dt>Half-Orc</dt><dd>Powerful and resilient; traditionally a mix of human and orc ancestry.</dd></div>
        <div><dt>Tiefling</dt><dd>Humanoids with fiendish ancestry, often with horns and magical abilities.</dd></div>
        <div><dt>Half-Elf</dt><dd>Combines human and elf ancestry in classic D&amp;D editions.</dd></div>
        <div><dt>Orc</dt><dd>Strong, determined, and built for adventure.</dd></div>
        <div><dt>Aasimar</dt><dd>Mortals connected to celestial beings, sometimes with radiant powers.</dd></div>
        <div><dt>Goliath</dt><dd>Tall, powerful mountain-dwellers known for their endurance.</dd></div>
      </dl>
      <p class="know-how-note">Available species depend on which D&amp;D edition and rules you use.</p>
    </div>
    <div class="know-how-races-art">
      <?php $artwork('races-dragonborn'); ?>
      <?php $artwork('races-adventurer'); ?>
    </div>
    <?php $render_resources('races'); ?>
  </section>

  <section class="know-how-section know-how-combat" aria-labelledby="know-how-combat">
    <div class="know-how-paper know-how-panel know-how-article">
      <h2 id="know-how-combat">Combat</h2>
      <p class="know-how-lead">Combat in Dungeons &amp; Dragons (D&amp;D) is turn-based. Players take turns fighting enemies using weapons, magic, and special abilities.</p>
      <h3>Roll for Initiative</h3>
      <p>At the beginning of combat, everyone rolls a D20 to determine the turn order.</p>
      <p>Higher roll = You act earlier.</p>
      <p>Lower roll = You act later.</p>
      <h3>Take Your Turn</h3>
      <p>On your turn, you usually have three main things you can do:</p>
      <p>Movement: Move up to your movement speed (often 30 feet).</p>
      <p>Action: Attack an enemy, cast a spell, dodge, help an ally, and more.</p>
      <p>Bonus Action: Use a special ability or spell that specifically allows a bonus action.</p>
      <p>You can also sometimes use a Reaction outside your turn, such as making an opportunity attack when an enemy moves away from you.</p>
      <p>Note: Not every character has something to do with their bonus action.</p>
      <h3>Attack an Enemy</h3>
      <p>Attacking usually works in three steps:</p>
      <p>Step 1: Roll to hit</p>
      <p>Roll a D20.</p>
      <p>Add your attack bonus.</p>
      <p>If the total meets or beats the enemy's Armor Class (AC), you hit!</p>
      <p>Example:</p>
      <p>Your attack roll: 14 + 5 = 19.</p>
      <p>Enemy's AC: 15.</p>
      <p>You hit!</p>
      <h3>Roll damage</h3>
      <p>If you hit, roll the weapon's damage dice and add any relevant modifiers.</p>
      <p>Example:</p>
      <p>Your sword deals 1D8 damage.</p>
      <p>You roll a 6.</p>
      <p>The enemy takes 6 damage.</p>
      <p>Step 3: Reduce enemy HP</p>
      <p>HP means Hit Points — how much damage a character can take before being knocked unconscious or killed.</p>
      <p>If the enemy has 20 HP and takes 6 damage, they now have 14 HP.</p>
      <h3>Casting Spells</h3>
      <p>Magic follows similar rules, but spells work differently.</p>
      <p>Fire Bolt: Usually requires an attack roll to hit.</p>
      <p>Fireball: Enemies roll saving throws to avoid or reduce its damage.</p>
      <p>Healing Word: Restores an ally's HP.</p>
      <p>Some spells require an attack roll, others require saving throws, and some work automatically.</p>
      <h3>Armor Class (AC)</h3>
      <p>AC determines how difficult you are to hit.</p>
      <p>Low AC = Easier to hit.</p>
      <p>High AC = Harder to hit.</p>
      <p>For example, if your AC is 16, an enemy generally needs an attack roll of at least 16 to hit you.</p>
    </div>
    <div class="know-how-combat-extra">
      <aside class="know-how-paper know-how-reminder">
        <h3>The 5 Things to Remember</h3>
        <ul>
          <li>Initiative = Who goes first?</li>
          <li>Movement = Where can I move?</li>
          <li>Action = What can I do?</li>
          <li>Attack roll = Did I hit?</li>
          <li>HP = How much damage can I take?</li>
        </ul>
      </aside>
      <?php $artwork('combat'); ?>
    </div>
    <?php $render_resources('combat'); ?>
  </section>

  <section class="know-how-section know-how-roleplay" aria-labelledby="know-how-roleplay">
    <div class="know-how-paper know-how-panel know-how-article">
      <h2 id="know-how-roleplay">Roleplay</h2>
      <p class="know-how-lead">Roleplay in Dungeons &amp; Dragons means pretending to be your character and deciding how they act, speak, and react to the world.</p>
      <p class="know-how-lead">Think of it like being the main character in a fantasy movie, except you decide what your character does!</p>
      <h3>You Play a Character</h3>
      <p>You create a character with:</p>
      <ol>
        <li>Name: Who are you?</li>
        <li>Race: What are you? (Elf, Human, Dragonborn, etc.)</li>
        <li>Class: What can you do? (Wizard, Fighter, Rogue, etc.)</li>
        <li>Personality: Are you brave, shy, funny, or greedy?</li>
        <li>Goal: What does your character want?</li>
      </ol>
      <h3>You Decide What to Say and Do</h3>
      <p>The Dungeon Master (DM) describes the world, and you decide how your character responds.</p>
      <p>Example:</p>
      <p>DM: "You enter a tavern. A mysterious stranger approaches you and asks, 'Are you looking for work?'"</p>
      <p>You could respond in different ways:</p>
      <p>The brave warrior: "What kind of work? I'll take on any challenge!"</p>
      <p>The suspicious rogue: "Who wants to know? And what's in it for you?"</p>
      <p>The funny bard: "Does the job come with free drinks?"</p>
      <p>The curious wizard: "Who are you, and how did you find me?"</p>
      <p>There is no single correct answer! You decide how your character behaves.</p>
      <h3>When Do You Roll Dice?</h3>
      <p>You don't roll dice for everything.</p>
      <p>You usually roll when:</p>
      <p>The outcome is uncertain.</p>
      <p>Your character attempts something challenging.</p>
      <p>Failure could have consequences.</p>
      <p>Example:</p>
      <p>You want to convince a guard to let you into a castle.</p>
      <ol>
        <li>You tell the DM: "I explain that I'm here to deliver an important message."</li>
        <li>The DM asks you to roll a Charisma (Persuasion) check.</li>
        <li>You roll a D20 and add your Persuasion modifier.</li>
        <li>The DM decides whether you succeed based on the result and the difficulty.</li>
      </ol>
      <p>You can also try to persuade someone by acting out the conversation. You don't need to be a great actor yourself!</p>
      <h3>You Can Try Almost Anything</h3>
      <p>Imagine you're exploring an abandoned castle.</p>
      <p>The DM says: "You hear strange noises behind a locked door."</p>
      <p>What do you do?</p>
      <p>Try to open the door.</p>
      <p>Listen carefully.</p>
      <p>Search for a key.</p>
      <p>Prepare your weapon.</p>
      <p>Cast a spell.</p>
      <p>Run away!</p>
      <p>Your choices shape the story, and the DM describes what happens next.</p>
      <h3>You Play Together</h3>
      <p>D&amp;D is a team game. You and the other players work together, solve problems, explore the world, and experience a shared adventure.</p>
      <p>You don't have to speak in a character voice or act everything out. You can simply say:</p>
      <p>"My character asks the shopkeeper if he has any magical items."</p>
      <p>That's roleplay, too!</p>
    </div>
    <?php $artwork('roleplay'); ?>
    <?php $render_resources('roleplay'); ?>
  </section>
</main>

<?php get_footer(null, ['know_how' => true]); ?>
