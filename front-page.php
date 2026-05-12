<?php
/**
 * Front Page Template
 * California Pirate Party - The Party of Digital Rights
 *
 * @package Pirate Rogue CA
 */
get_header();
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-text">
      <div class="hero-badge">The Party of Digital Rights</div>
      <h1>We don't ask for <span class="accent">permission</span>.<span class="cursor"></span></h1>
      <p>The California Pirate Party fights for privacy, transparency, and civil liberties in the digital age. No corporate money. No hidden agendas. Just your rights.</p>

      <div class="hero-signup">
        <form class="hero-signup-form" action="" method="post">
          <input type="email" name="email" placeholder="your@email.com" required>
          <button type="submit">Get Updates</button>
        </form>
        <div class="hero-signup-note">Join 2,400+ pirates. Unsubscribe anytime. We don't sell data &mdash; obviously.</div>
      </div>

      <div class="hero-actions">
        <a href="<?php echo esc_url(home_url('/join/')); ?>" class="btn-red">Join the Crew</a>
        <a href="#manifesto" class="btn-wire">Read the Manifesto</a>
      </div>
    </div>

    <!-- TERMINAL -->
    <div class="terminal">
      <div class="terminal-bar">
        <div class="terminal-dot red"></div>
        <div class="terminal-dot yellow"></div>
        <div class="terminal-dot green"></div>
        <span class="terminal-title">pirate@california ~</span>
      </div>
      <div class="terminal-body">
        <span class="comment"># check your rights</span><br>
        <span class="prompt">$</span> <span class="cmd">privacy --status --state=CA</span><br>
        <span class="output">WARNING: 47 surveillance programs active</span><br>
        <span class="output">WARNING: Your ISP sold your data 12x this year</span><br>
        <span class="output">WARNING: Facial recognition used in 23 CA cities</span><br>
        <span class="output">WARNING: 0 major parties fighting for you</span><br><br>
        <span class="comment"># fix it</span><br>
        <span class="prompt">$</span> <span class="cmd">capirates --join --fight-back</span><br>
        <span class="output">&#10003; Registration complete.</span><br>
        <span class="output">&#10003; Welcome to the crew, pirate.</span><br>
        <span class="output">&#10003; Digital rights: activated.</span><br><br>
        <span class="prompt">$</span> <span class="cmd cursor-blink">_</span>
      </div>
    </div>
  </div>
</section>

<!-- NEWS — Latest Dispatches (pulls from WordPress posts) -->
<section class="news-section" id="news">
  <div class="news-inner">
    <div class="news-header">
      <h2>Latest Dispatches</h2>
      <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">View all news &rarr;</a>
    </div>
    <div class="news-grid">
      <?php
      $news_query = new WP_Query(array(
        'posts_per_page' => 3,
        'post_status' => 'publish',
        'ignore_sticky_posts' => true,
      ));
      if ($news_query->have_posts()) :
        while ($news_query->have_posts()) : $news_query->the_post();
      ?>
        <div class="news-card">
          <div class="news-card-date"><?php echo get_the_date('Y-m-d'); ?></div>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo wp_trim_words(get_the_excerpt(), 30); ?></p>
        </div>
      <?php
        endwhile;
        wp_reset_postdata();
      else :
      ?>
        <!-- Fallback content when no posts exist -->
        <div class="news-card">
          <div class="news-card-date"><?php echo date('Y-m-d'); ?></div>
          <h3><a href="#">Welcome to the California Pirate Party</a></h3>
          <p>We're rebuilding our digital presence. Stay tuned for news about digital rights, privacy advocacy, and upcoming events.</p>
        </div>
        <div class="news-card">
          <div class="news-card-date"><?php echo date('Y-m-d'); ?></div>
          <h3><a href="#">Join the Movement</a></h3>
          <p>Register as a Pirate voter, volunteer your skills, or run for office. Every member strengthens the fight for digital freedom.</p>
        </div>
        <div class="news-card">
          <div class="news-card-date"><?php echo date('Y-m-d'); ?></div>
          <h3><a href="#">Our Platform: The Digital Bill of Rights</a></h3>
          <p>Six pillars for a free California: privacy, open government, net neutrality, copyright reform, democracy, and personal autonomy.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- MANIFESTO / PLATFORM -->
<section class="manifesto" id="manifesto">
  <div class="manifesto-inner">
    <div class="manifesto-left">
      <div class="manifesto-label">// Our Platform // v2026.1</div>
      <h2>The Digital Bill of Rights</h2>
      <p>We're not left. We're not right. We're the upgrade. Six pillars for a free California.</p>
      <a href="<?php echo esc_url(home_url('/platform/')); ?>" class="btn-wire">Read full platform</a>
    </div>
    <ul class="manifesto-points">
      <li>
        <span class="point-num">01</span>
        <div>
          <h3>Kill the Surveillance State</h3>
          <p>End warrantless data collection. Ban facial recognition by law enforcement. Encrypt everything by default. Your phone is not a tracking device.</p>
        </div>
      </li>
      <li>
        <span class="point-num">02</span>
        <div>
          <h3>Open-Source Government</h3>
          <p>All publicly funded software must be open source. Government data belongs to the public. No more black-box algorithms deciding your fate.</p>
        </div>
      </li>
      <li>
        <span class="point-num">03</span>
        <div>
          <h3>Free the Internet</h3>
          <p>Net neutrality. Universal broadband. Break up telecom monopolies. The internet is infrastructure, not a luxury product.</p>
        </div>
      </li>
      <li>
        <span class="point-num">04</span>
        <div>
          <h3>Fix Copyright &amp; Patents</h3>
          <p>Shorten copyright terms. End patent trolling. Fair use is a right, not a loophole. Knowledge wants to be free.</p>
        </div>
      </li>
      <li>
        <span class="point-num">05</span>
        <div>
          <h3>Democracy 2.0</h3>
          <p>Ranked-choice voting. Open primaries. Publicly funded elections. End gerrymandering with algorithmic redistricting.</p>
        </div>
      </li>
      <li>
        <span class="point-num">06</span>
        <div>
          <h3>Personal Autonomy</h3>
          <p>Your body, your mind, your choices. Drug policy reform. Right to repair. Freedom from morality legislation.</p>
        </div>
      </li>
    </ul>
  </div>
</section>

<!-- TESTIMONIALS — "Why I'm a Pirate" -->
<section class="testimonials" id="voices">
  <div class="testimonials-inner">
    <div class="testimonials-header">
      <div class="manifesto-label">// Community</div>
      <h2>Why I'm a Pirate</h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-quote">I'm a software engineer who watched the government mandate backdoors in the tools I build. The Democrats don't care. The Republicans actively want it. The Pirates are the only party that understands the threat.</div>
        <div class="testimonial-author">
          <div class="testimonial-avatar">M</div>
          <div>
            <div class="testimonial-name">Maria C.</div>
            <div class="testimonial-role">Software Engineer, San Jose</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-quote">I registered Pirate because I'm tired of voting for the lesser evil. This is a party that actually has the guts to say what I'm thinking about surveillance, about patents, about the way corporations own our government.</div>
        <div class="testimonial-author">
          <div class="testimonial-avatar">J</div>
          <div>
            <div class="testimonial-name">James T.</div>
            <div class="testimonial-role">Teacher, Oakland</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-quote">I run a small repair shop. Right to repair isn't just policy for me, it's my livelihood. The Pirate Party is the only one putting it in their platform and meaning it. They have my vote and my donation.</div>
        <div class="testimonial-author">
          <div class="testimonial-avatar">R</div>
          <div>
            <div class="testimonial-name">Rosa L.</div>
            <div class="testimonial-role">Small Business Owner, LA</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ACTION GRID -->
<section class="action-section" id="action">
  <div class="action-inner">
    <div class="action-header">
      <h2>Get Involved</h2>
      <p>Three ways to join the movement. Pick one. Pick all three.</p>
    </div>
    <div class="action-grid">
      <div class="action-card">
        <div class="action-num">01</div>
        <h3>Register Pirate</h3>
        <p>Change your voter registration to the CA Pirate Party. Takes 2 minutes. Sends a message to Sacramento that can't be ignored.</p>
        <a href="<?php echo esc_url(home_url('/register/')); ?>">Register now &rarr;</a>
      </div>
      <div class="action-card">
        <div class="action-num">02</div>
        <h3>Volunteer</h3>
        <p>Code, design, write, organize, canvass. We're a party built by hackers, makers, and activists. Bring your skills.</p>
        <a href="<?php echo esc_url(home_url('/volunteer/')); ?>">Sign up &rarr;</a>
      </div>
      <div class="action-card">
        <div class="action-num">03</div>
        <h3>Run for Office</h3>
        <p>School board, city council, water district, state legislature. We'll help you get on the ballot and win.</p>
        <a href="<?php echo esc_url(home_url('/run-for-office/')); ?>">Learn how &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- DONATE -->
<section class="donate-strip" id="donate">
  <div class="manifesto-label">// Fund the Fight</div>
  <h2>Power the Movement</h2>
  <p>100% goes to organizing, outreach, and candidate support. No corporate donors. No PAC money. Just pirates.</p>
  <div class="donate-row">
    <a href="<?php echo esc_url(home_url('/donate/?amount=10')); ?>">$10</a>
    <a href="<?php echo esc_url(home_url('/donate/?amount=25')); ?>">$25</a>
    <a href="<?php echo esc_url(home_url('/donate/?amount=50')); ?>">$50</a>
    <a href="<?php echo esc_url(home_url('/donate/?amount=100')); ?>">$100</a>
    <a href="<?php echo esc_url(home_url('/donate/')); ?>">$___</a>
  </div>
  <br>
  <div class="donate-note">Contributions are not tax-deductible. Paid for by the California Pirate Party.</div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-section">
  <div class="newsletter-inner">
    <h2>Stay in the Loop</h2>
    <p>Get party news, event invites, and digital rights alerts. No spam, no tracking pixels, no data sharing. We practice what we preach.</p>
    <form class="newsletter-form" action="" method="post">
      <input type="email" name="email" placeholder="your@email.com" required>
      <button type="submit">Subscribe</button>
    </form>
    <div class="newsletter-note">Unsubscribe anytime. Your data stays with us and only us.</div>
  </div>
</section>

<?php get_footer(); ?>
