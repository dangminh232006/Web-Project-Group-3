<?php
require_once "functions.php";
require_once "settings.php";
require_once "db_functions.php";

$conn = connect_database($host, $user, $pwd, $sql_db);
create_about_table($conn);
$members = [];
$result = mysqli_query($conn, "SELECT * FROM about ORDER BY display_order");
while ($row = mysqli_fetch_assoc($result)) {
    $members[] = $row;
}
mysqli_close($conn);

$page_title = "Careers at Apple - About Group 3";
$page_description = "Meet Group 3, the COS10026 students who built the Apple Careers recruitment website: class details, contributions, quotes, group photo and fun facts.";
$page_keywords = "Group 3, COS10026, Swinburne, team members, student IDs, contributions, fun facts";
$page_css = "about.css";
$current_page = "about";
include "header.inc";
?>
  <main id="main-content" tabindex="-1">
    <div class="container">

      <h1>About Group 3</h1>
      <p>
        We are the COS10026 Web Technology Project team that designed and built this
        Apple Careers website, first with HTML5 and CSS3 and then with PHP and MySQL.
      </p>

      <section id="group-details" aria-labelledby="group-heading">
        <h2 id="group-heading">Group and class details</h2>
        <ul>
          <li>Group name: <strong>Group 3</strong>
            <ul>
              <li>Unit: COS10026 Web Technology Project</li>
              <li>Company for this project: Apple (Apple Online Store web team)</li>
            </ul>
          </li>
          <li>Class
            <ul>
              <li>Day: Wednesday</li>
              <li>Time: 09:00 to 12:00</li>
              <li>Tutor: Thomas Harrison</li>
            </ul>
          </li>
        </ul>
      </section>

      <section id="project-brief" aria-labelledby="brief-heading">
        <h2 id="brief-heading">Selected project brief</h2>
        <p>
          For Assessment 2: Applied Web Project, Group 3 selected Apple as the company for a recruitment
          website. Part 1 built the static site; Part 2 turns it into a database-driven application.
        </p>
        <ul>
          <li><strong>Company and team:</strong> Apple, Apple Online Store web team in Sydney.</li>
          <li><strong>Advertised roles:</strong> loaded from the jobs table and searchable on the Jobs page.</li>
          <li><strong>Website pages:</strong> Home, Jobs, Apply, About, and a protected HR manager area.</li>
          <li><strong>Technology and delivery:</strong> PHP and MySQL on a local XAMPP server, with server-side
            validation, prepared statements and hashed passwords. No JavaScript.</li>
        </ul>
        <p>
          This is an educational project. The vacancies and salaries are fictional, the site is not
          affiliated with Apple, and applications should only contain made-up test data.
        </p>
      </section>

      <section id="members" aria-labelledby="members-heading">
        <h2 id="members-heading">Members and contributions</h2>
        <dl class="members">
<?php foreach ($members as $member) { ?>
          <dt><?php echo escape_html($member["member_name"]); ?> <span class="student-id"><?php echo escape_html($member["student_id"]); ?></span></dt>
          <dd><strong>Project Part 1:</strong> <?php echo escape_html($member["part1_contribution"]); ?></dd>
          <dd><strong>Project Part 2:</strong> <?php echo escape_html($member["part2_contribution"]); ?></dd>
          <dd class="quote"><span lang="vi">&quot;<?php echo escape_html($member["quote_vietnamese"]); ?>&quot;</span> (Vietnamese)</dd>
          <dd>English translation: <?php echo escape_html($member["quote_english"]); ?></dd>
<?php } ?>
        </dl>
      </section>

      <section id="photo" aria-labelledby="photo-heading">
        <h2 id="photo-heading">Our group</h2>
        <figure id="group-photo">
          <!-- Coordinator-supplied deterministic collage of the four original portraits; faces unchanged. -->
          <img src="images/group-collage.jpg" alt="Four Group 3 member portraits arranged in two rows" width="1200" height="1320">
          <figcaption>Group 3 member portrait collage. Top row: Tran Vo Nhat Minh and Bui Dang Minh. Bottom row: Le Ho Hoang Lan and Nguyen Quang Thang.</figcaption>
        </figure>
      </section>

      <section id="fun-facts" aria-labelledby="facts-heading">
        <h2 id="facts-heading">Fun facts</h2>
        <div class="table-wrapper">
          <table>
            <caption>Fun facts about the members of Group 3</caption>
            <thead>
              <tr>
                <th>Member</th>
                <th>Dream job</th>
                <th>Coding snack</th>
                <th>Hometown</th>
                <th>Favourite Apple product</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Bui Dang Minh</td>
                <td>Data scientist</td>
                <td>Matcha latte</td>
                <td>Hanoi, Vietnam</td>
                <td>MacBook Air</td>
              </tr>
              <tr>
                <td>Le Ho Hoang Lan</td>
                <td>Software engineer</td>
                <td>Iced coffee</td>
                <td>Hanoi, Vietnam</td>
                <td>MacBook Pro</td>
              </tr>
              <tr>
                <td>Nguyen Quang Thang</td>
                <td>Full-stack developer</td>
                <td>Potato chips</td>
                <td>Hanoi, Vietnam</td>
                <td>iPhone</td>
              </tr>
              <tr>
                <td>Tran Vo Nhat Minh</td>
                <td>UI/UX designer</td>
                <td>Milk tea</td>
                <td>Hanoi, Vietnam</td>
                <td>iPad Pro</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section id="why-apple" aria-labelledby="why-heading">
        <h2 id="why-heading">Why we chose Apple</h2>
        <p>
          Apple is known for clean design, attention to detail and a strong focus on accessibility and privacy.
          Building a careers site in that style pushed us to keep the layout simple, use plenty of white space,
          write in plain language and check every page with the W3C validators and an accessibility checker.
        </p>
      </section>

      <section id="credits" aria-labelledby="credits-heading">
        <h2 id="credits-heading">Sources and GenAI acknowledgement</h2>
        <h3>Sources</h3>
        <ul>
          <li>Company background and job content: adapted from Apple Inc. and Apple (Australia),
            <a href="https://www.apple.com/au/">https://www.apple.com/au/</a>. The roles are fictional and written for this unit.</li>
          <li>Logo glyph: adapted from Devicon apple-original, <a href="https://devicon.dev/">https://devicon.dev/</a> (MIT licence).
            The Apple name and logo are trademarks of Apple Inc. and are used here for education only.</li>
          <li>Acknowledgement of Country: wording follows the Swinburne COS10026 Canvas page; the Traditional Custodians are named
            using the City of Sydney, <a href="https://www.cityofsydney.nsw.gov.au/">https://www.cityofsydney.nsw.gov.au/</a>.</li>
          <li>Home page illustration: original artwork made with AI assistance. The group photo combines our own photographs.</li>
          <li>PHP and MySQL techniques: COS10026 lecture and lab materials, and the PHP manual,
            <a href="https://www.php.net/manual/en/">https://www.php.net/manual/en/</a>.</li>
        </ul>
        <h3>GenAI acknowledgement</h3>
        <p>
          We used two GenAI tools to support Part 1 and Part 2. In Part 2 they helped us review the PHP and SQL code against
          the brief, find and fix bugs, test the pages and the database, check the HTML and CSS with the W3C validators,
          package the submission and draft our presentation notes.
        </p>
        <ul>
          <li>Tool and model: Claude Code with Claude Opus 5.5 (Anthropic)</li>
          <li>Tool and model: Codex with GPT-6.2 Astra (OpenAI)</li>
        </ul>
        <p>Prompts used in Part 2 (translated from Vietnamese):</p>
        <ol>
          <li>"Check whether our group is still missing anything for the Applied Web Project Part 2 brief."</li>
          <li>"Check our CSS files with the W3C CSS validator."</li>
          <li>"Check every rubric criterion again and tell us whether we meet the highest band."</li>
        </ol>
        <p>
          Every member read, tested and adapted the AI output before it was used, and each member can explain the code
          in their own part.
        </p>
      </section>

    </div>
  </main>

<?php include "footer.inc"; ?>
