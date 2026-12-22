<?php
namespace Baltimore\Migration;
if (!defined("ABSPATH")) exit;
function balt_demo_news_records() {
    return array(
        'charity-gala' => array(
            'title' => 'Annual Charity Gala & Fundraiser',
            'date' => '2026-03-15 18:00:00',
            'excerpt' => 'Join us for an evening of inspiration and giving at our annual gala. Enjoy dinner, live music, and hear stories of hope from those we serve.',
            'body' => 'This sample story illustrates a charity gala announcement, with space for event information, a fundraising appeal, and a recap of community support. The sample date and activities are illustrative only.',
            'image' => 'charity-gala.jpg',
        ),
        'food-drive' => array(
            'title' => 'Spring Food Drive Kicks Off',
            'date' => '2026-02-28 09:00:00',
            'excerpt' => 'Help us stock our pantries for families in need. Drop off non-perishable items at any of our locations through April 30th.',
            'body' => 'This sample announcement illustrates a seasonal food drive. A real story could include a list of requested items, participating parish locations and volunteer opportunities. No collection is being announced by this demo.',
            'image' => 'food-drive.jpg',
        ),
        'community-outreach' => array(
            'title' => 'Community Outreach Day',
            'date' => '2026-02-28 08:00:00',
            'excerpt' => 'Meet our team and learn about our services. Free health screenings, resource fair, and family activities. All are welcome!',
            'body' => 'This sample article illustrates a community outreach event, with space to describe partner organizations, family activities and available services. It is fictional test content and not a real event invitation.',
            'image' => 'community-outreach.jpg',
        ),
        'parish-life-1' => array('title' => 'Parish Choir Welcomes New Voices', 'date' => '2026-04-10 09:00:00', 'excerpt' => 'A fictional news feature about parish choir welcomes new voices.', 'body' => 'This illustrative story demonstrates how parish life news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'community-outreach.jpg', 'term_slug' => 'balt-demo-parish-life', 'term_name' => '[Demo] Parish Life'),
        'parish-life-2' => array('title' => 'A Morning of Fellowship and Coffee', 'date' => '2026-04-11 09:00:00', 'excerpt' => 'A fictional news feature about a morning of fellowship and coffee.', 'body' => 'This illustrative story demonstrates how parish life news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'food-drive.jpg', 'term_slug' => 'balt-demo-parish-life', 'term_name' => '[Demo] Parish Life'),
        'parish-life-3' => array('title' => 'Volunteers Prepare the Parish Garden', 'date' => '2026-04-12 09:00:00', 'excerpt' => 'A fictional news feature about volunteers prepare the parish garden.', 'body' => 'This illustrative story demonstrates how parish life news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'charity-gala.jpg', 'term_slug' => 'balt-demo-parish-life', 'term_name' => '[Demo] Parish Life'),
        'parish-life-4' => array('title' => 'Celebrating a Parish Anniversary', 'date' => '2026-04-13 09:00:00', 'excerpt' => 'A fictional news feature about celebrating a parish anniversary.', 'body' => 'This illustrative story demonstrates how parish life news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'community-outreach.jpg', 'term_slug' => 'balt-demo-parish-life', 'term_name' => '[Demo] Parish Life'),
        'parish-life-5' => array('title' => 'Families Gather for a Community Picnic', 'date' => '2026-04-14 09:00:00', 'excerpt' => 'A fictional news feature about families gather for a community picnic.', 'body' => 'This illustrative story demonstrates how parish life news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'food-drive.jpg', 'term_slug' => 'balt-demo-parish-life', 'term_name' => '[Demo] Parish Life'),
        'catholic-education-1' => array('title' => 'Students Explore Science Through Hands-On Projects', 'date' => '2026-04-10 09:00:00', 'excerpt' => 'A fictional news feature about students explore science through hands-on projects.', 'body' => 'This illustrative story demonstrates how catholic education news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'community-outreach.jpg', 'term_slug' => 'balt-demo-catholic-education', 'term_name' => '[Demo] Catholic Education'),
        'catholic-education-2' => array('title' => 'School Library Launches Reading Challenge', 'date' => '2026-04-11 09:00:00', 'excerpt' => 'A fictional news feature about school library launches reading challenge.', 'body' => 'This illustrative story demonstrates how catholic education news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'food-drive.jpg', 'term_slug' => 'balt-demo-catholic-education', 'term_name' => '[Demo] Catholic Education'),
        'catholic-education-3' => array('title' => 'Student Artwork Celebrates the Seasons', 'date' => '2026-04-12 09:00:00', 'excerpt' => 'A fictional news feature about student artwork celebrates the seasons.', 'body' => 'This illustrative story demonstrates how catholic education news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'charity-gala.jpg', 'term_slug' => 'balt-demo-catholic-education', 'term_name' => '[Demo] Catholic Education'),
        'catholic-education-4' => array('title' => 'Teachers Share Classroom Innovations', 'date' => '2026-04-13 09:00:00', 'excerpt' => 'A fictional news feature about teachers share classroom innovations.', 'body' => 'This illustrative story demonstrates how catholic education news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'community-outreach.jpg', 'term_slug' => 'balt-demo-catholic-education', 'term_name' => '[Demo] Catholic Education'),
        'catholic-education-5' => array('title' => 'School Community Celebrates Music and Art', 'date' => '2026-04-14 09:00:00', 'excerpt' => 'A fictional news feature about school community celebrates music and art.', 'body' => 'This illustrative story demonstrates how catholic education news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'food-drive.jpg', 'term_slug' => 'balt-demo-catholic-education', 'term_name' => '[Demo] Catholic Education'),
        'community-service-1' => array('title' => 'Volunteers Assemble Winter Care Packages', 'date' => '2026-04-10 09:00:00', 'excerpt' => 'A fictional news feature about volunteers assemble winter care packages.', 'body' => 'This illustrative story demonstrates how community service news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'community-outreach.jpg', 'term_slug' => 'balt-demo-community-service', 'term_name' => '[Demo] Community Service'),
        'community-service-2' => array('title' => 'Neighbors Join a Community Cleanup', 'date' => '2026-04-11 09:00:00', 'excerpt' => 'A fictional news feature about neighbors join a community cleanup.', 'body' => 'This illustrative story demonstrates how community service news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'food-drive.jpg', 'term_slug' => 'balt-demo-community-service', 'term_name' => '[Demo] Community Service'),
        'community-service-3' => array('title' => 'Local Pantry Receives Donations', 'date' => '2026-04-12 09:00:00', 'excerpt' => 'A fictional news feature about local pantry receives donations.', 'body' => 'This illustrative story demonstrates how community service news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'charity-gala.jpg', 'term_slug' => 'balt-demo-community-service', 'term_name' => '[Demo] Community Service'),
        'community-service-4' => array('title' => 'Youth Groups Organize a Service Project', 'date' => '2026-04-13 09:00:00', 'excerpt' => 'A fictional news feature about youth groups organize a service project.', 'body' => 'This illustrative story demonstrates how community service news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'community-outreach.jpg', 'term_slug' => 'balt-demo-community-service', 'term_name' => '[Demo] Community Service'),
        'community-service-5' => array('title' => 'Community Partners Share Volunteer Resources', 'date' => '2026-04-14 09:00:00', 'excerpt' => 'A fictional news feature about community partners share volunteer resources.', 'body' => 'This illustrative story demonstrates how community service news can highlight people, activities and community involvement. All details are fictional.', 'image' => 'food-drive.jpg', 'term_slug' => 'balt-demo-community-service', 'term_name' => '[Demo] Community Service'),
    );
}

function balt_mc_demo_specs(): array {
    return array(
    'balt_campaign' => array(
        'categories' => array( 'Outreach', 'Support' ),
        'posts' => array(
            array( 'A Community Food Drive Across Local Parishes', 'Explore how a coordinated food drive could bring parish communities together to support neighbors experiencing food insecurity.' ),
            array( 'Supporting Catholic Schools This Fall', 'A sample campaign spotlighting educational opportunities and ways to help students thrive.' ),
            array( 'Warm Coats for Winter: Parish Giving Initiative', 'A demonstration of a seasonal donation campaign with collection dates, volunteer opportunities, and outreach goals.' ),
            array( 'Building Connections Through Parish Outreach', 'See an example of how a community campaign can share its mission, progress, and next steps.' ),
        ),
    ),
    'balt_event' => array(
        'categories' => array( 'Community', 'Faith & Prayer' ),
        'posts' => array(
            array( 'Advent Evening of Prayer and Reflection', 'A fictional evening of music, prayer, and reflection for the Advent season.' ),
            array( 'Young Adult Community Service Day', 'A sample volunteer gathering showcasing event details, registration information, and parish participation.' ),
            array( 'Catholic Schools Open House Weekend', 'Explore an example of a multi-site school event announcement for parents and families.' ),
            array( 'Parish Choir Festival and Community Gathering', 'An illustrative event for worship music and fellowship across local parish communities.' ),
        ),
    ),
    'balt_podcast' => array(
        'categories' => array( 'Faith Conversations', 'Community Voices' ),
        'posts' => array(
            array( 'Faith & Community: Why Service Matters', 'An example podcast episode on volunteering, compassion, and local service.' ),
            array( 'Conversations on Catholic Education', 'A fictional podcast discussion about formation, school life, and family support.' ),
            array( 'Ministry Voices: Stories from Volunteers', 'Sample episode notes about the experiences of volunteers serving local communities.' ),
            array( 'Understanding the Liturgical Year: Advent', 'An example introductory episode exploring the meaning and traditions of Advent.' ),
        ),
    ),
    'balt_video' => array(
        'categories' => array( 'Faith in Action', 'Education' ),
        'posts' => array(
            array( 'A Day in the Life of Parish Outreach', 'A placeholder video feature on charitable programs and community partnerships.' ),
            array( 'Inside a Catholic School Classroom', 'A fictional visual story highlighting teaching, student life, and faith formation.' ),
            array( 'Volunteer Spotlight: Serving Our Neighbors', 'A demonstration of a video profile celebrating local volunteers.' ),
            array( 'Discovering Sacred Art and Architecture', 'An example video article featuring church buildings, craftsmanship, and history.' ),
        ),
    ),
    'balt_press' => array(
        'categories' => array( 'Announcements', 'Community Updates' ),
        'posts' => array(
            array( 'Archdiocese Shares Community Outreach Plans', 'A fictional press release announcing a proposed community-service initiative.' ),
            array( 'Catholic Schools Provide Annual Program Update', 'An example institutional news release on academic and community programs.' ),
            array( 'Parishes Coordinate Seasonal Food Collection', 'A placeholder press item about collaboration among several parish communities.' ),
            array( 'New Resources for Parish Volunteer Leaders', 'An illustrative public notice highlighting available materials and training.' ),
        ),
    ),
    'balt_letter' => array(
        'categories' => array( 'Pastoral Letters', 'Seasonal Reflections' ),
        'posts' => array(
            array( 'A Pastoral Note on Hope and Service', 'A sample letter reflecting on generosity and the call to serve others.' ),
            array( 'Encouragement for Families and Educators', 'An illustrative message supporting families, teachers, and students.' ),
            array( 'Reflections on the Season of Advent', 'A fictional seasonal letter inviting readers to prayer and preparation.' ),
            array( 'With Gratitude to Parish Volunteers', 'A sample note of appreciation for people contributing to parish life.' ),
        ),
    ),
    'balt_homily' => array(
        'categories' => array( 'Sunday Reflections', 'Feast Days' ),
        'posts' => array(
            array( 'Walking Together in Faith', 'A sample Sunday homily exploring faith, community, and shared responsibility.' ),
            array( 'Called to Serve One Another', 'An illustrative feast-day reflection on vocation and compassion.' ),
            array( 'Mercy and the Work of Reconciliation', 'A placeholder homily focusing on forgiveness, mercy, and renewal.' ),
            array( 'Prayer, Hope, and a Life of Service', 'An example homily about prayer and finding purpose through caring for others.' ),
        ),
    ),
);
}

function balt_demo_policies_categories() {
    return array(
        'facilities-real-estate' => array('Facilities & Real Estate', 'Norms for the stewardship, maintenance, and acquisition of Church property and facilities.'),
        'fiscal-services' => array('Fiscal Services', 'Financial governance, internal controls, audit, and investment policies for parishes, schools, and agencies.'),
        'human-resources' => array('Human Resources', 'Employment practices, conduct standards, and workplace policies for Archdiocesan personnel.'),
        'information-technology' => array('Information Technology', 'Standards for technology use, data security, and systems across Archdiocesan entities.'),
        'risk-management' => array('Risk Management', 'Insurance, safety, and risk-mitigation guidance to protect people and property.'),
        'sacraments' => array('Sacraments', 'Norms and directives governing the celebration and recording of the sacraments.'),
    );
}

// Exact numbered titles from Figma 357:8327; keys are policy numbers, not WP IDs.
function balt_demo_policies_records() {
    return array(
        100 => 'Corporate Governance & Leadership',
        101 => 'Budgeting',
        102 => 'General Ledger & Financial Reporting',
        103 => 'Receipts',
        104 => 'Special Control Procedures For Schools',
        105 => 'Disbursements',
        106 => 'Payroll Records',
        107 => 'Bank Account And Petty Cash Regulations',
        108 => 'Charitable Contributions',
        109 => 'Internal Control Policies For Related Organizations',
        110 => 'Fundraiser Controls',
        111 => 'Bank Fraud Prevention',
        200 => 'Ethics | Whistle Blower Policy',
        201 => 'Reporting Suspected Fraud Or Dishonest Conduct',
        202 => 'Investigations Procedures',
        203 => 'Actions Constituting Fraud',
        204 => 'Maintaining Confidentiality',
        205 => 'Whistle Blower Protections',
        300 => 'Conflicts Of Interest',
        301 => 'Conflicts Of Interest Prohibited',
        302 => 'Acceptance Of Gifts, Favors Or Entertainment',
        303 => 'Outside Employment',
        304 => 'Capital Projects',
        305 => 'Investments / Investment Management',
        306 => 'Boards, Councils, And Committees',
        307 => 'Duty To Disclose Conflicts Of Interests',
        308 => 'Questions Or Concerns Regarding Conflicts Of Interest',
        400 => 'Internal Audit Policies And Procedures',
        401 => 'Mission Statement And Objectives',
        402 => 'Audit Authority',
        403 => 'Audit Responsibilities',
        404 => 'Audit Process and Procedures',
        500 => 'Parish & School Reporting Calendar',
        501 => 'Reporting Calendar',
        600 => 'Special Assessments Of Parishes For The Support Of Catholic Schools',
        601 => 'General Provisions',
        602 => 'Implementation',
        603 => 'Satisfaction of Special Assessment',
        700 => 'Catholic Community Foundation Endowments',
        701 => 'Recording CCF Funds',
        800 => 'Investment Management',
        801 => 'Organizations Established For Investment Management',
        802 => 'Investment Options',
        803 => 'Investment Procedures',
        900 => 'Extraordinary Administration',
    );
}

function balt_demo_policies_resource_labels() {
    return array(
        'MD State Personal Property Return Form',
        'Substantiation and Disclosure Rules for Charitable Contributions',
        'Tax Information for Businesses',
        'IRS Group Ruling - 2025',
        'Tax Guide for Churches and Religious Organizations',
        'Credit Card User Guidelines',
    );
}

function balt_demo_policies_paragraph( $text ) {
    return '<!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
}
function balt_demo_policies_heading( $text ) {
    return '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $text ) . '</h3><!-- /wp:heading -->';
}
function balt_demo_policies_content( $number, $title ) {
    $blocks = array('<!-- wp:paragraph --><p><strong>DEMO ONLY: Layout and search test content. Not an approved or authoritative Archdiocesan policy.</strong></p><!-- /wp:paragraph -->');
    if ( 100 !== (int) $number ) {
        $blocks[] = balt_demo_policies_paragraph( 'This is a sample document for ' . $number . ' ' . $title . '. The title is taken from the Figma category design; the actual policy text was not supplied.' );
        $blocks[] = balt_demo_policies_heading( 'Purpose and scope' );
        $blocks[] = balt_demo_policies_paragraph( 'Placeholder for the approved policy purpose, scope, and relevant definitions. This content is for testing the document layout and search only.' );
        $blocks[] = balt_demo_policies_heading( 'Policy details' );
        $blocks[] = balt_demo_policies_paragraph( 'Replace this paragraph with the approved policy provisions and any supporting documentation before publishing real content.' );
        return implode( "\n\n", $blocks );
    }
    // Source text from the supplied Figma single-policy mockup 357:5230.
    $intro = array(
        'A) Parish should have 2 lay Corporators approved by the Archbishop, as well as, fully functional Pastoral Council and Finance Committee with terms of 5- years, 3-years and 3-years, respectively. These terms can be renewable.',
        'B) Corporators, Pastoral Council and Finance Committee members may not serve as voting members on any of the other committees.',
        'C) Corporators, Finance Committee and Pastoral Council should meet at least quarterly, minutes should be taken and documented for each meeting and these minutes should be maintained at the Parish office.',
        'D) Minutes of the Parish Corporators meetings should be sent to the Chancery at least annually.',
        'E) Parish’s budget should be reviewed and approved by the Corporators and Pastoral Council before it is finalized and sent to the Archdiocese of Baltimore.',
        'F) Finance staff (i.e. Business Manager, Accountant) should attend the Finance Committee meetings.',
        'G) Parish/School should create a Conflict of Interest statement and require that all committee members (Finance, Pastoral Council, Corporators and School Board) agree to and sign.',
    );
    foreach ( $intro as $text ) { $blocks[] = balt_demo_policies_paragraph( $text ); }
    $sections = array(
        '100.1 Facilities Condition Assessment' => array('Parish/School should contact a qualified vendor (i.e. EMG) to develop a Facilities Condition Assessment (long-term maintenance plan) that anticipates the costs associated with maintaining their buildings, property, etc. This plan should identify all major facilities components (i.e. buildings, roofs, boilers, parking lots, etc.), their estimated remaining life and the cost to repair/replace each component. This plan should be used during the annual budgeting process.'),
        '100.2 Segregation of Duties' => array(
            'When it comes to segregation of duties, small business best practices are especially important. A lack of segregation of duties is a significant contributing factor in almost all occurrences of fraud, and is often found to be a weakness during post-analysis of system compromises. Segregation of duties means the steps in key processes are divided among two or more people so no one individual can act alone to subvert a process for his or her own gain or purposes.',
            'A) Individuals with the ability to input transactions into accounting records (QuickBooks Online and/or FACTS) should not receive, count, transport, or take custody of funds and should not have access or knowledge of the combination to safe(s) where funds are held.',
            'B) These individuals should not sign checks, have access or use of credit cards or approve disbursements.',
        ),
        '100.3 Ethics Hotline Posters' => array('The Parish/School should hang at least 3 Ethics Hotline posters up in prominent locations throughout their facility to ensure that employees, volunteers, parents, parishioners, vendors and other interested parties can confidentially report concerns related to human resource issues or financial misconduct.'),
        '100.4 Parish Finance Councils' => array('All parishes are required to have an active, qualified Finance Council as mandated by the revised Code of Canon Law, Canon 537. The parish finance council is regulated by the requirements of both universal canon law and the laws and policies of the Archdiocese of Baltimore. The Finance Council supports the Pastor in establishing a parish budget, managing the temporal goods of the Parish and ensuring that adequate funds are available to maintain the parish and its programs. In the Archdiocese of Baltimore, the Finance Council works in collaboration with the Parish Pastoral Council (the Pastoral Council).'),
    );
    foreach ( $sections as $heading => $paragraphs ) {
        $blocks[] = balt_demo_policies_heading( $heading );
        foreach ( $paragraphs as $text ) { $blocks[] = balt_demo_policies_paragraph( $text ); }
    }
    $blocks[] = '<!-- wp:paragraph --><p><a href="#demo-resource-notice">Please see the full policy document at the following page.</a></p><!-- /wp:paragraph -->';
    $blocks[] = '<!-- wp:heading {"level":3,"anchor":"demo-resource-notice"} --><h3 class="wp-block-heading" id="demo-resource-notice">Demo resource links</h3><!-- /wp:heading -->';
    $blocks[] = balt_demo_policies_paragraph( 'The document and Additional Resources links are demonstration placeholders. Actual files and verified destinations were not supplied.' );
    return implode( "\n\n", $blocks );
}
