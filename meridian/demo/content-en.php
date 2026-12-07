<?php
/**
 * English demo content: every seeded page and Insights post.
 *
 * Built from the page-starter shapes (Task 8) with page-specific data. Links come from
 * $url( seed key ), so they always point at the real English permalink.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/**
 * English pages and posts.
 *
 * @param callable $url  Seed key => permalink in this language.
 * @param array    $img  Image name => attachment ID (0 when missing).
 * @param int      $form The English contact form ID.
 * @return array{pages: array, posts: array}
 */
function meridian_content_en( callable $url, array $img, int $form ): array {
	$contact_band = fn( string $heading, string $intro ) => meridian_seed_block(
		'contact',
		array(
			'heading'      => $heading,
			'intro'        => $intro,
			'form'         => (string) $form,
			'show_details' => 1,
		)
	);
	$talk = meridian_seed_link( 'Talk to a partner', $url( 'contact' ) );

	$pages = array();

	$pages['home'] = array(
		'title'   => 'Home',
		'slug'    => 'home',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Tax, risk and compliance advisory in Chicago since 2009',
					'heading'    => 'Tax and compliance advice that holds up',
					'intro'      => 'We plan and file taxes, test controls and prepare privately held healthcare and manufacturing companies for the reviews their lenders and regulators ask for.',
					'primary'    => $talk,
					'secondary'  => meridian_seed_link( 'See our services', $url( 'services' ) ),
					'background' => $img['chicago-lakefront'],
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '280', 'label' => 'Clients served each year' ),
						array( 'figure' => '$61M', 'label' => 'Research credits claimed for clients since 2015' ),
						array( 'figure' => '31', 'label' => 'States where our clients file returns' ),
						array( 'figure' => '96%', 'label' => 'Of clients renew with us every year' ),
					),
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Two practices, two industries',
					'intro'   => 'We stay narrow on purpose. Every partner has spent at least a decade on one of these four areas, so you get answers in the first meeting instead of a research memo three weeks later.',
					'cards'   => array(
						array(
							'image' => $img['tax-review'],
							'title' => 'Tax advisory',
							'text'  => 'Federal and multistate planning, research credits, sales and use tax, and support when the IRS or a state sends a letter.',
							'link'  => meridian_seed_link( 'Tax advisory', $url( 'service-tax' ) ),
						),
						array(
							'image' => $img['compliance-document'],
							'title' => 'Risk and compliance',
							'text'  => 'Internal controls, SOC 2 readiness, HIPAA risk analysis and outsourced internal audit, sized for a company without a large audit department.',
							'link'  => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ),
						),
						array(
							'image' => $img['hospital-corridor'],
							'title' => 'Healthcare',
							'text'  => 'Physician groups, surgery centers, behavioral health and home health agencies, plus the billing companies that serve them.',
							'link'  => meridian_seed_link( 'Healthcare', $url( 'industry-health' ) ),
						),
						array(
							'image' => $img['factory-robotics'],
							'title' => 'Manufacturing',
							'text'  => 'Family-owned and private equity backed manufacturers in metal fabrication, plastics, food processing and industrial components.',
							'link'  => meridian_seed_link( 'Manufacturing', $url( 'industry-mfg' ) ),
						),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'The partner you meet is the partner who does the work',
					'body'       => '<p>Most firms our size win the work with a partner and deliver it with a first-year associate. We do not. Each engagement is led by one of our eleven partners, supported by a senior manager who has worked with clients like you for years.</p><p>You get a fixed fee for each stage, a named team and a short written update every two weeks. When a question comes up in April, you call someone who already knows your business.</p>',
					'image'      => $img['team-meeting'],
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'About the firm', $url( 'about' ) ),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'How a first engagement runs',
					'intro'   => 'Most new clients start with a fixed-fee review. It takes four to six weeks and tells you what to fix first.',
					'steps'   => array(
						array( 'title' => 'First conversation', 'text' => 'A partner spends an hour with your CFO or controller, free of charge, to understand the business and the deadline you are working against.' ),
						array( 'title' => 'Review', 'text' => 'We read three years of returns, your entity chart and your current controls, then interview the people who run them.' ),
						array( 'title' => 'Findings', 'text' => 'You get a written list of issues and opportunities, each with an estimated dollar value and the effort needed to act on it.' ),
						array( 'title' => 'Ongoing work', 'text' => 'You decide what we take on. Many clients keep us for annual compliance and planning; others take the plan and run it themselves.' ),
					),
				)
			),
			meridian_seed_block(
				'testimonial',
				array(
					'quote'   => 'Meridian found $1.4 million in research credits we had never claimed, then fixed our sales tax process so we stopped paying tax on exempt equipment. They explained every number to our board in plain English.',
					'name'    => 'Karen Holloway',
					'role'    => 'Chief Financial Officer',
					'company' => 'Bellwood Precision Components',
				)
			),
			$contact_band( 'Tell us what you are working on', 'A partner reads every inquiry and replies within one business day. If you have a filing deadline or an audit date, mention it so we can plan around it.' ),
		),
	);

	$pages['services'] = array(
		'title'   => 'Services',
		'slug'    => 'services',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Services',
					'heading'    => 'Tax advisory, risk and compliance',
					'intro'      => 'Two practices that work side by side, so your tax positions and your controls are built to support each other.',
					'primary'    => $talk,
					'background' => $img['conference-room'],
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Our practices',
					'intro'   => 'Each practice has its own partners and staff. Clients who use both get one engagement lead and one invoice.',
					'cards'   => array(
						array(
							'image' => $img['tax-review'],
							'icon'  => 'document',
							'title' => 'Tax advisory',
							'text'  => 'Planning and compliance for corporations, partnerships and their owners: federal and state returns, research credits, sales and use tax, entity structure and IRS examinations.',
							'link'  => meridian_seed_link( 'Explore tax advisory', $url( 'service-tax' ) ),
						),
						array(
							'image' => $img['compliance-document'],
							'icon'  => 'shield',
							'title' => 'Risk and compliance',
							'text'  => 'Controls that satisfy lenders, private equity owners and regulators: control design and testing, SOC 2 readiness, HIPAA risk analysis and outsourced internal audit.',
							'link'  => meridian_seed_link( 'Explore risk and compliance', $url( 'service-risk' ) ),
						),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'How we scope and price the work',
					'intro'   => 'No hourly surprises. Every stage has a fixed fee agreed before it starts.',
					'steps'   => array(
						array( 'title' => 'Call', 'text' => 'An hour with a partner, at no charge, to agree the question we are answering and the deadline.' ),
						array( 'title' => 'Proposal', 'text' => 'Within five business days you receive a written scope, the team, the timetable and a fixed fee per stage.' ),
						array( 'title' => 'Delivery', 'text' => 'Work starts with a kickoff meeting and a document request list. You hear from us every two weeks, in writing.' ),
						array( 'title' => 'Close-out', 'text' => 'We walk your team through the results, hand over every working paper and agree what, if anything, comes next.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Common questions about working with us',
					'intro'   => '',
					'items'   => array(
						array( 'question' => 'What size of company do you work with?', 'answer' => '<p>Most clients are privately held, with revenue between $20 million and $500 million and between 50 and 2,000 employees. We also work with the owners of those businesses on their personal and family tax planning.</p>' ),
						array( 'question' => 'Are you a CPA firm?', 'answer' => '<p>Yes. Meridian Advisory is a licensed CPA firm in Illinois, and our partners hold CPA licenses in Illinois, Indiana and Wisconsin. Several also hold the CISA or CIA credential for controls and audit work.</p>' ),
						array( 'question' => 'Do you audit financial statements?', 'answer' => '<p>No. We do not issue audit opinions, which means we can advise you on tax and controls without the independence limits your auditor works under. We coordinate closely with your audit firm.</p>' ),
						array( 'question' => 'How quickly can you start?', 'answer' => '<p>A first conversation can usually happen within the week. Review work typically starts two to three weeks after the proposal is signed. For an IRS notice with a short response window, <a href="' . esc_url( $url( 'contact' ) ) . '">tell us the date</a> and we will start sooner.</p>' ),
					),
				)
			),
			$contact_band( 'Not sure which practice you need?', 'Describe the problem in a few lines. A partner will tell you who should look at it, even if the answer is another firm.' ),
		),
	);

	$pages['service-tax'] = array(
		'title'   => 'Tax advisory',
		'slug'    => 'tax-advisory',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'dark',
					'eyebrow' => 'Tax advisory',
					'heading' => 'Pay what you owe. Claim what you are owed.',
					'intro'   => 'Planning and compliance for privately held companies and their owners, from the federal return to sales tax in a state where you just hired one salesperson.',
					'primary' => meridian_seed_link( 'Request a proposal', $url( 'contact' ) ),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'What the work covers',
					'body'       => '<p>Most of our tax clients come to us with one question, such as an unclaimed credit or a letter from a state, and stay because we find the next three. A typical year includes:</p><ul><li>Federal and multistate returns for C corporations, S corporations and partnerships</li><li>Research and development credit studies, with the documentation an examiner expects</li><li>Nexus reviews, sales and use tax, and voluntary disclosure agreements</li><li>Entity structure for acquisitions, reorganizations and succession</li><li>Income tax provision support for companies with audited statements</li><li>Representation in IRS and state examinations</li></ul>',
					'image'      => $img['tax-review'],
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'Read our latest tax notes', $url( 'insights' ) ),
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '1,100', 'label' => 'Federal and state returns filed each year' ),
						array( 'figure' => '$61M', 'label' => 'Research credits claimed since 2015' ),
						array( 'figure' => '31', 'label' => 'States where our clients file' ),
						array( 'figure' => '210', 'label' => 'Research credit studies completed since 2015' ),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'How a tax engagement runs',
					'intro'   => 'The first year takes the most effort. After that, planning and filing follow a calendar you can see a year ahead.',
					'steps'   => array(
						array( 'title' => 'Baseline', 'text' => 'We review three years of returns, your entity chart and where you have people, property and sales.' ),
						array( 'title' => 'Plan', 'text' => 'You receive a ranked list of exposures and opportunities, each with an estimated value and the work needed.' ),
						array( 'title' => 'File', 'text' => 'We prepare and file the returns, amend prior years where it pays, and keep the support in one shared folder.' ),
						array( 'title' => 'Review quarterly', 'text' => 'Every quarter we check estimates, new states and new transactions, so nothing waits until March.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Questions about tax advisory',
					'intro'   => 'If your question is not here, ask a partner directly.',
					'items'   => array(
						array( 'question' => 'Do you prepare returns or only advise?', 'answer' => '<p>Both. Most clients have us prepare their federal and state returns, because planning works best when the same team files the result. Some keep their existing preparer and use us for planning, credits and examinations.</p>' ),
						array( 'question' => 'Can we still claim research credits for past years?', 'answer' => '<p>Usually, yes. A refund claim is generally open for three years from the date the return was filed. We review open years first and tell you what a claim is likely to be worth before you commit to a full study.</p>' ),
						array( 'question' => 'We just received a notice from a state. What should we do?', 'answer' => '<p>Do not ignore it, and do not pay it before someone has read it. Many notices are based on estimates and can be reduced. Send us a copy with the response date, and a manager will call you the same day.</p>' ),
						array( 'question' => 'Do we have to file in every state where we sell?', 'answer' => '<p>Not always. Since 2018, most states can require sales tax collection once your sales into the state pass a threshold, often $100,000 a year, even with no office there. Income tax rules differ again. A nexus review maps where you must file and where you can safely stop.</p>' ),
						array( 'question' => 'How are fees set for a research credit study?', 'answer' => '<p>We quote a fixed fee after a free scoping call. We do not work on a contingency basis, because a fee tied to the size of the credit gives the wrong incentive when the claim is examined.</p>' ),
					),
				)
			),
			$contact_band( 'Start with your last three returns', 'Tell us what kind of entity you are and where you operate. A tax partner will tell you where we would look first.' ),
		),
	);

	$pages['service-risk'] = array(
		'title'   => 'Risk and compliance',
		'slug'    => 'risk-and-compliance',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'dark',
					'eyebrow' => 'Risk and compliance',
					'heading' => 'Controls that pass the first review',
					'intro'   => 'We design and test controls for companies that have outgrown informal processes but do not need a large internal audit department.',
					'primary' => meridian_seed_link( 'Request a proposal', $url( 'contact' ) ),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'What the work covers',
					'body'       => '<p>Our risk and compliance clients usually call when someone outside the company asks for evidence: a lender before a refinancing, a buyer in due diligence, a hospital system before signing a contract. We help with:</p><ul><li>Internal control design, documentation and testing</li><li>SOC 2 readiness for billing, software and data services companies</li><li>HIPAA security risk analysis and remediation plans</li><li>Compliance program reviews against the OIG General Compliance Program Guidance</li><li>CMMC readiness for manufacturers in the defense supply chain</li><li>Outsourced and co-sourced internal audit</li></ul>',
					'image'      => $img['compliance-document'],
					'image_side' => 'left',
					'button'     => meridian_seed_link( 'See the industries we serve', $url( 'industries' ) ),
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '140', 'label' => 'Control reviews completed since 2019' ),
						array( 'figure' => '38', 'label' => 'Clients taken through a first SOC 2 report' ),
						array( 'figure' => '5', 'label' => 'Months from kickoff to a typical SOC 2 Type 1 report' ),
						array( 'figure' => '12', 'label' => 'Companies where we run internal audit' ),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'How a controls engagement runs',
					'intro'   => 'A readiness project usually takes twelve to twenty weeks, depending on how much is already written down.',
					'steps'   => array(
						array( 'title' => 'Assess', 'text' => 'We interview process owners, walk through key systems and compare what happens today with what the framework requires.' ),
						array( 'title' => 'Design', 'text' => 'Together we write the missing controls and policies, sized for your team rather than copied from a larger company.' ),
						array( 'title' => 'Test', 'text' => 'We test each control the way an examiner would, using samples, and fix what fails before anyone outside sees it.' ),
						array( 'title' => 'Report', 'text' => 'You receive a findings report for management and the board, and we brief the examining firm if one is involved.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Questions about risk and compliance',
					'intro'   => '',
					'items'   => array(
						array( 'question' => 'Is a SOC 2 report the same as an audit?', 'answer' => '<p>No. A SOC 2 report is an examination by an independent CPA firm of the controls over a service you provide, measured against the Trust Services Criteria. It says nothing about your financial statements. Customers ask for it because it shows how you protect their data.</p>' ),
						array( 'question' => 'Can you issue our SOC 2 report?', 'answer' => '<p>No, and that is deliberate. We prepare you for the examination and work alongside the firm that issues the report, which keeps the examination independent. We can introduce you to firms we have worked with.</p>' ),
						array( 'question' => 'How often should we update our HIPAA risk analysis?', 'answer' => '<p>The Security Rule expects an accurate and thorough risk analysis that stays current. Most of our healthcare clients repeat it every year, and again after a major change such as a new electronic health record system or an acquisition.</p>' ),
						array( 'question' => 'We are a small company. Is internal audit worth it?', 'answer' => '<p>A full department rarely is. Many clients buy forty to eighty hours a quarter from us instead, aimed at the two or three areas their board or lender worries about most.</p>' ),
					),
				)
			),
			$contact_band( 'Facing a deadline from a lender or customer?', 'Tell us who is asking for evidence and by when. We will tell you honestly whether the date is realistic.' ),
		),
	);

	$pages['industries'] = array(
		'title'   => 'Industries',
		'slug'    => 'industries',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'dark',
					'eyebrow' => 'Industries',
					'heading' => 'Two industries, known in detail',
					'intro'   => 'Healthcare providers and manufacturers make up eight in ten of our clients. Knowing their rules and systems means less time explaining and more time fixing.',
					'primary' => $talk,
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Where we work',
					'intro'   => '',
					'cards'   => array(
						array(
							'image' => $img['hospital-corridor'],
							'title' => 'Healthcare',
							'text'  => 'Physician groups, ambulatory surgery centers, behavioral health providers, home health agencies and healthcare billing companies. About 110 clients.',
							'link'  => meridian_seed_link( 'Healthcare', $url( 'industry-health' ) ),
						),
						array(
							'image' => $img['factory-robotics'],
							'title' => 'Manufacturing',
							'text'  => 'Metal fabrication, plastics, food processing and industrial components, from family-owned plants to private equity platforms. About 115 clients.',
							'link'  => meridian_seed_link( 'Manufacturing', $url( 'industry-mfg' ) ),
						),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Why we stay focused',
					'body'       => '<p>A generalist firm learns your industry on your time. We chose two industries in 2009 and have not added a third, because depth is what our clients pay for.</p><p>The remaining clients are distributors, logistics companies and professional practices that share the same problems: multistate tax, lender reporting and controls that have to work with a small finance team.</p>',
					'image'      => $img['conference-room'],
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'About the firm', $url( 'about' ) ),
				)
			),
			$contact_band( 'Tell us about your business', 'Share your industry, your size and what prompted you to look. A partner who knows your sector will reply.' ),
		),
	);

	$pages['industry-health'] = array(
		'title'   => 'Healthcare',
		'slug'    => 'healthcare',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Healthcare',
					'heading'    => 'Tax and compliance for healthcare providers',
					'intro'      => 'Payer audits, privacy rules and ownership structures that general advisors rarely see. We work with them every week.',
					'primary'    => meridian_seed_link( 'Talk to our healthcare team', $url( 'contact' ) ),
					'background' => $img['hospital-corridor'],
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Where we help healthcare clients most',
					'intro'   => 'These four requests make up most of our healthcare work.',
					'cards'   => array(
						array( 'icon' => 'shield', 'title' => 'HIPAA security risk analysis', 'text' => 'A risk analysis that covers every system holding patient data, with a remediation plan your IT team can finish.', 'link' => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ) ),
						array( 'icon' => 'document', 'title' => 'Compliance program reviews', 'text' => 'A review of your compliance program against the OIG guidance, with a board report and a twelve-month work plan.', 'link' => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ) ),
						array( 'icon' => 'scale', 'title' => 'Practice and owner tax planning', 'text' => 'Entity structure, multistate filings for telehealth and owner compensation for physician-owned practices.', 'link' => meridian_seed_link( 'Tax advisory', $url( 'service-tax' ) ) ),
						array( 'icon' => 'chart', 'title' => 'Revenue cycle controls', 'text' => 'Controls over charge capture, payment posting and refunds, the areas payers and buyers test first.', 'link' => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ) ),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'What we have learned in healthcare',
					'body'       => '<p>Most compliance problems in a growing practice are not fraud. They are a new location that never got a policy update, a billing vendor nobody has reviewed and a shared login on the front desk computer.</p><p>We start where the risk is: the systems that hold patient data and the steps between a visit and a payment. Then we write controls that clinical staff will actually follow.</p>',
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'Read our healthcare notes', $url( 'insights' ) ),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Questions from healthcare clients',
					'intro'   => '',
					'items'   => array(
						array( 'question' => 'Do you work with private equity backed practices?', 'answer' => '<p>Yes. About a third of our healthcare clients have a private equity owner. We often report to both the practice leadership and the sponsor, and we are used to management services organization structures.</p>' ),
						array( 'question' => 'Will you sign a business associate agreement?', 'answer' => '<p>Yes. We sign a business associate agreement before we see any protected health information, and we limit our access to what the engagement needs.</p>' ),
						array( 'question' => 'Can you help us prepare for a payer audit?', 'answer' => '<p>We help you organize the documentation, test a sample of claims the way the auditor will and fix process gaps before the audit starts. We do not provide legal representation; we work with your healthcare counsel when one is involved.</p>' ),
					),
				)
			),
			$contact_band( 'Talk to someone who knows healthcare', 'Tell us what kind of provider you are, how many locations you run and what prompted the question.' ),
		),
	);

	$pages['industry-mfg'] = array(
		'title'   => 'Manufacturing',
		'slug'    => 'manufacturing',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Manufacturing',
					'heading'    => 'Tax and controls for private manufacturers',
					'intro'      => 'Research credits, sales tax on equipment, lender covenants and defense supplier rules. We have worked in Midwest plants since 2009.',
					'primary'    => meridian_seed_link( 'Talk to our manufacturing team', $url( 'contact' ) ),
					'background' => $img['factory-robotics'],
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Where we help manufacturers most',
					'intro'   => 'The same four questions come up in almost every plant we visit.',
					'cards'   => array(
						array( 'icon' => 'chart', 'title' => 'Research and development credits', 'text' => 'Engineering changes, tooling and process improvements often qualify. We document them so the claim holds up.', 'link' => meridian_seed_link( 'Tax advisory', $url( 'service-tax' ) ) ),
						array( 'icon' => 'building', 'title' => 'Sales and use tax exemptions', 'text' => 'Most states exempt manufacturing equipment and some utilities. Many plants still pay tax on both.', 'link' => meridian_seed_link( 'Tax advisory', $url( 'service-tax' ) ) ),
						array( 'icon' => 'scale', 'title' => 'Controls for lenders and owners', 'text' => 'Inventory counts, cost accounting and month-end close that stand up to a covenant review or a sale process.', 'link' => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ) ),
						array( 'icon' => 'shield', 'title' => 'CMMC readiness', 'text' => 'Defense suppliers need a documented security program before contract renewals. We prepare you for the assessment.', 'link' => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ) ),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'What we have learned in manufacturing',
					'body'       => '<p>In a plant, tax and controls problems usually start on the floor. An engineer improves a process and nobody records the hours, so the credit is lost. A machine is bought with sales tax because the purchasing team never received the exemption certificate.</p><p>We spend the first days of an engagement with operations and purchasing, not only finance, and we leave behind simple routines that keep the evidence as the work happens.</p>',
					'image'      => $img['factory-floor'],
					'image_side' => 'left',
					'button'     => meridian_seed_link( 'Read our manufacturing notes', $url( 'insights' ) ),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Questions from manufacturers',
					'intro'   => '',
					'items'   => array(
						array( 'question' => 'Do routine engineering changes really qualify for the research credit?', 'answer' => '<p>Often they do. The test is whether the work tried to resolve technical uncertainty through experimentation, not whether it produced a new product. New tooling, process changes and prototype runs are common qualifying activities.</p>' ),
						array( 'question' => 'Can you work around our production schedule?', 'answer' => '<p>Yes. We schedule floor interviews and inventory observations around your shifts and shutdowns, and most document requests go to finance, not to the line.</p>' ),
						array( 'question' => 'Do you work with private equity owned manufacturers?', 'answer' => '<p>Yes. We support portfolio companies with quality of earnings preparation, controls before a sale and tax structuring for add-on acquisitions, and we can report to the sponsor as well as to management.</p>' ),
					),
				)
			),
			$contact_band( 'Talk to someone who knows manufacturing', 'Tell us what you make, where your plants are and what prompted the question.' ),
		),
	);

	$pages['about'] = array(
		'title'   => 'About',
		'slug'    => 'about',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'About Meridian Advisory',
					'heading'    => 'An independent Chicago firm since 2009',
					'intro'      => 'Three partners left a national firm to give mid-sized companies senior attention. Today we are 46 people, and a partner still leads every engagement.',
					'background' => $img['chicago-lakefront'],
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Why we started the firm',
					'body'       => '<p>Our founders spent their early careers in the tax and risk practices of a national accounting firm. They saw the same pattern again and again: mid-sized clients were sold by partners and served by whoever was free.</p><p>Meridian is built the other way around. We keep teams small, we take on fewer clients than we could, and we do not sell software or accept referral fees. Our advice is the advice we would give our own business.</p>',
					'image'      => $img['team-meeting'],
					'image_side' => 'right',
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '46', 'label' => 'People on the team' ),
						array( 'figure' => '11', 'label' => 'Partners, each leading their own engagements' ),
						array( 'figure' => '17', 'label' => 'Average years of partner experience' ),
						array( 'figure' => '96%', 'label' => 'Of clients renew every year' ),
					),
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Founding partners',
					'intro'   => 'All three still lead client engagements.',
					'cards'   => array(
						array( 'icon' => 'people', 'title' => 'Laura Brennan, CPA', 'text' => 'Managing partner. Leads the tax practice and the firm\'s manufacturing clients. Twenty-four years in federal and multistate tax.' ),
						array( 'icon' => 'people', 'title' => 'David Okafor, CPA, CISA', 'text' => 'Partner, risk and compliance. Former internal audit director at a regional hospital system. Leads SOC 2 and HIPAA work.' ),
						array( 'icon' => 'people', 'title' => 'Miguel Santos, CPA', 'text' => 'Partner, healthcare. Advises physician groups and their owners on structure, tax and compliance. Fluent in Spanish.' ),
					),
				)
			),
			meridian_seed_block(
				'testimonial',
				array(
					'quote'   => 'Our HIPAA risk analysis used to be a binder nobody opened. Meridian turned it into a twelve-item plan, and by our next payer audit eleven of the twelve were closed.',
					'name'    => 'Anil Mehra',
					'role'    => 'Chief Executive Officer',
					'company' => 'Lakeshore Orthopedic Partners',
				)
			),
			$contact_band( 'Meet the team', 'Come to our office at Lakeview Plaza or invite us to yours. A first conversation with a partner costs nothing.' ),
		),
	);

	$pages['contact'] = array(
		'title'   => 'Contact',
		'slug'    => 'contact',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'light',
					'eyebrow' => 'Contact',
					'heading' => 'Talk to a partner',
					'intro'   => 'Tell us what you are working on. A partner reads every inquiry and replies within one business day, and the first conversation is free.',
				)
			),
			$contact_band( 'Send us your question', 'Include your filing deadline or audit date if you have one. We use your details only to reply to this inquiry, as our privacy policy explains.' ),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'What happens next',
					'intro'   => '',
					'items'   => array(
						array( 'question' => 'Who reads my message?', 'answer' => '<p>A partner in the practice that fits your question. If it touches both tax and controls, both partners see it.</p>' ),
						array( 'question' => 'Is the first conversation really free?', 'answer' => '<p>Yes. The first hour is free and carries no obligation. If we are not the right firm for the work, we will say so and suggest who might be.</p>' ),
						array( 'question' => 'Can we meet in person?', 'answer' => '<p>Yes. Our office is at 200 Lakeview Plaza in Chicago, and we visit clients across Illinois, Indiana and Wisconsin. Read more <a href="' . esc_url( $url( 'about' ) ) . '">about the firm</a>.</p>' ),
					),
				)
			),
		),
	);

	$pages['privacy'] = array(
		'title'   => 'Privacy policy',
		'slug'    => 'privacy-policy',
		'content' => array(
			meridian_seed_p( 'This policy explains what information Meridian Advisory collects through this website, how we use it and the choices you have.' ),
			meridian_seed_h2( 'Information we collect' ),
			meridian_seed_p( 'When you use our contact form, we collect your name, your email address, your company if you give it, and your message. We do not ask for financial account numbers, tax identification numbers or health information through this website, and we ask you not to send them.' ),
			meridian_seed_p( 'The site sets one cookie that remembers your language choice. We do not use advertising cookies.' ),
			meridian_seed_h2( 'How we use it' ),
			meridian_seed_ul(
				array(
					'To reply to your inquiry and arrange a first conversation',
					'To keep a record of the inquiry for up to two years',
					'To meet our legal and professional obligations as a CPA firm',
				)
			),
			meridian_seed_p( 'We do not sell personal information and we do not share it with advertisers.' ),
			meridian_seed_h2( 'Client information' ),
			meridian_seed_p( 'Information you share with us as a client is covered by your engagement letter and by the professional standards that apply to CPA firms, not by this website policy.' ),
			meridian_seed_h2( 'Your choices' ),
			meridian_seed_p( 'You can ask us to show you, correct or delete the information we hold about you. Write to hello@meridian-advisory.example or use the <a href="' . esc_url( $url( 'contact' ) ) . '">contact page</a>, and we will reply within thirty days.' ),
		),
	);

	$pages['insights'] = array(
		'title'   => 'Insights',
		'slug'    => 'insights',
		'excerpt' => 'Short notes from our partners on tax, controls and compliance for healthcare and manufacturing companies.',
		'content' => array(),
	);

	$pages['stress'] = array(
		'title'   => 'Layout test',
		'slug'    => 'layout-test',
		'status'  => 'private',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Layout test page: long headings, many cards and many questions',
					'heading'    => 'Multistate tax, research credit documentation and internal control testing for privately held manufacturers',
					'intro'      => 'This private page holds the longest content the demo uses, so layout checks can confirm nothing overflows on a phone.',
					'primary'    => meridian_seed_link( 'Request a proposal for a multistate nexus review', $url( 'contact' ) ),
					'secondary'  => meridian_seed_link( 'See every service we offer', $url( 'services' ) ),
					'background' => $img['factory-floor'],
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '1,100', 'label' => 'Federal and state returns filed every year for clients in thirty-one states' ),
						array( 'figure' => '$61M', 'label' => 'Research and development credits claimed and documented since 2015' ),
						array( 'figure' => '96%', 'label' => 'Of clients renew their engagement with us every year' ),
						array( 'figure' => '2009', 'label' => 'Year the firm opened its office at Lakeview Plaza in Chicago' ),
					),
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Nine areas where clients most often ask for help in their first year with us',
					'intro'   => 'Nine cards, some with photos, some with icons and some with long titles, to test how the grid wraps.',
					'cards'   => array(
						array( 'image' => $img['tax-review'], 'title' => 'Federal and multistate income tax compliance for pass-through entities', 'text' => 'Partnership and S corporation returns, composite filings and owner withholding in every state where the business has nexus.', 'link' => meridian_seed_link( 'Tax advisory', $url( 'service-tax' ) ) ),
						array( 'image' => $img['compliance-document'], 'title' => 'SOC 2 readiness', 'text' => 'Gap assessment, control design and a mock examination before the independent firm arrives.', 'link' => meridian_seed_link( 'Risk and compliance', $url( 'service-risk' ) ) ),
						array( 'image' => $img['hospital-corridor'], 'title' => 'HIPAA security risk analysis', 'text' => 'Every system that holds patient data, ranked by risk, with a plan your IT team can finish in a year.', 'link' => meridian_seed_link( 'Healthcare', $url( 'industry-health' ) ) ),
						array( 'icon' => 'chart', 'title' => 'Research and development credit studies with contemporaneous documentation', 'text' => 'Interviews with engineers, time records and project files assembled the way an examiner expects to see them.' ),
						array( 'icon' => 'building', 'title' => 'Sales and use tax', 'text' => 'Exemption certificates, equipment purchases and utility exemptions for plants in several states.' ),
						array( 'icon' => 'scale', 'title' => 'Entity structure', 'text' => 'Reorganizations, acquisitions and succession plans for family-owned companies.' ),
						array( 'icon' => 'shield', 'title' => 'Cybersecurity Maturity Model Certification readiness', 'text' => 'Documented security practices for manufacturers that supply the Department of Defense.' ),
						array( 'icon' => 'document', 'title' => 'Internal audit', 'text' => 'Forty to eighty hours a quarter, aimed at the areas the board worries about most.' ),
						array( 'icon' => 'people', 'title' => 'Owner and family tax planning', 'text' => 'Compensation, gifting and estate planning for the people who own the business.' ),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'Five stages of a combined tax and controls engagement',
					'intro'   => 'More steps than the usual four, to test how the row wraps.',
					'steps'   => array(
						array( 'title' => 'First conversation', 'text' => 'An hour with a partner to agree the question and the deadline.' ),
						array( 'title' => 'Document request', 'text' => 'A single list covering returns, entity charts, policies and system access.' ),
						array( 'title' => 'Fieldwork', 'text' => 'Interviews, walkthroughs and sample testing over three to six weeks.' ),
						array( 'title' => 'Findings and recommendations', 'text' => 'A written report ranked by value and effort, discussed with management before it goes to the board.' ),
						array( 'title' => 'Implementation support', 'text' => 'Help with the fixes your team chooses to make, for as long as you need it.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Twelve questions, to test a long list of answers',
					'intro'   => '',
					'items'   => array(
						array( 'question' => 'What size of company do you work with?', 'answer' => '<p>Privately held companies with revenue between $20 million and $500 million.</p>' ),
						array( 'question' => 'Are you a licensed CPA firm?', 'answer' => '<p>Yes, licensed in Illinois, with partners licensed in Illinois, Indiana and Wisconsin.</p>' ),
						array( 'question' => 'Do you audit financial statements?', 'answer' => '<p>No. We advise on tax and controls and work alongside your audit firm.</p>' ),
						array( 'question' => 'How long does a research and development credit study take for a company with several plants?', 'answer' => '<p>Six to ten weeks, depending on how many projects and how much documentation already exists.</p>' ),
						array( 'question' => 'Can you represent us in an IRS examination?', 'answer' => '<p>Yes. Our partners represent clients before the IRS and state tax agencies.</p>' ),
						array( 'question' => 'Do you sign business associate agreements?', 'answer' => '<p>Yes, before we see any protected health information.</p>' ),
						array( 'question' => 'Can you issue our SOC 2 report?', 'answer' => '<p>No. We prepare you, and an independent CPA firm issues the report.</p>' ),
						array( 'question' => 'How do you price the work?', 'answer' => '<p>A fixed fee for each stage, agreed before the stage starts.</p>' ),
						array( 'question' => 'Do you work with private equity owners?', 'answer' => '<p>Yes, and we can report to the sponsor as well as to management.</p>' ),
						array( 'question' => 'Can you work around our production schedule and our month-end close calendar?', 'answer' => '<p>Yes. We plan interviews and observations around shifts, shutdowns and the close.</p>' ),
						array( 'question' => 'Where is your office?', 'answer' => '<p>200 Lakeview Plaza, Suite 1400, Chicago. We also visit clients across the Midwest.</p>' ),
						array( 'question' => 'How do we start?', 'answer' => '<p>Use the <a href="' . esc_url( $url( 'contact' ) ) . '">contact page</a> and a partner will reply within one business day.</p>' ),
					),
				)
			),
			$contact_band( 'A contact band at the end of a long page', 'The form, the firm details and this introduction should all fit at phone width.' ),
		),
	);

	$posts = array(
		'insight-section-174' => array(
			'title'   => 'Section 174 at year-end: research costs on your 2026 return',
			'slug'    => 'section-174-research-costs-2026-return',
			'date'    => '2026-11-12 09:00:00',
			'excerpt' => 'Domestic research costs are deductible in the year they are paid again. What that means for your 2026 return and your year-end planning.',
			'content' => array(
				meridian_seed_p( 'For tax years that began after December 31, 2024, domestic research and experimental costs can again be deducted in the year they are paid or incurred. The 2025 law that restored the deduction is no longer new, but many mid-sized companies will see its full effect only when they close their 2026 books. Research performed outside the United States is still amortized over fifteen years.' ),
				meridian_seed_h2( 'The 2022 to 2024 balance' ),
				meridian_seed_p( 'From 2022 to 2024, domestic research costs had to be capitalized and spread over five years. The part of those costs not yet amortized did not disappear. Companies could generally deduct the remaining balance on their 2025 return or spread it over their 2025 and 2026 returns. If your company chose to spread it, part of that deduction belongs on your 2026 return, and it should already be in your forecast and your estimated payments.' ),
				meridian_seed_h2( 'Before your 2026 year-end' ),
				meridian_seed_ul(
					array(
						'Confirm how your 2025 return treated the remaining 2022 to 2024 balance, and what is left for 2026',
						'Include the research deduction in your fourth-quarter estimated payments',
						'Review how the deduction and your research credit work together, because one affects the other',
						'Keep project and time records current, so next year\'s credit study does not start from memory',
					)
				),
				meridian_seed_p( 'This note is general information, not advice for your situation. Talk to your tax advisor before you act on it.' ),
			),
		),
		'insight-hipaa' => array(
			'title'   => 'Five findings we see in almost every HIPAA risk analysis',
			'slug'    => 'five-hipaa-risk-analysis-findings',
			'date'    => '2026-10-20 09:00:00',
			'excerpt' => 'After more than sixty risk analyses for physician groups and surgery centers, the same five gaps keep coming back. Most cost little to fix.',
			'content' => array(
				meridian_seed_p( 'We have completed more than sixty HIPAA security risk analyses for physician groups, surgery centers and behavioral health providers. The same five findings appear in nearly all of them.' ),
				meridian_seed_h2( 'The five findings' ),
				meridian_seed_ul(
					array(
						'An asset inventory that misses laptops, tablets and cloud services added in the last two years',
						'Shared logins at the front desk or in the clinical area',
						'Audit logs that are switched on but never reviewed',
						'Vendors with access to patient data but no business associate agreement on file',
						'Backups that run every night but have never been restored in a test',
					)
				),
				meridian_seed_h2( 'Why they matter' ),
				meridian_seed_p( 'None of these is dramatic on its own. Together they are what turns a lost laptop or a phishing email into a reportable breach. Each one can usually be closed within a quarter, with tools the practice already pays for.' ),
			),
		),
		'insight-lender-controls' => array(
			'title'   => 'What lenders look for in a manufacturer\'s internal controls',
			'slug'    => 'what-lenders-look-for-in-controls',
			'date'    => '2026-09-08 09:00:00',
			'excerpt' => 'Before a refinancing, a bank will test more than your covenants. These are the controls their field examiners ask about first.',
			'content' => array(
				meridian_seed_p( 'When a manufacturer refinances, the lender sends a field examiner before the credit committee meets. The examiner is not auditing the financial statements. They want to know whether the numbers in your borrowing base can be trusted.' ),
				meridian_seed_h2( 'Where examiners look first' ),
				meridian_seed_ul(
					array(
						'Inventory counts: how often, who counts, and how differences are resolved',
						'Receivables: aging accuracy, credit memos and customer concentration',
						'Cutoff: whether shipments and invoices land in the same month',
						'Segregation of duties in purchasing and payments',
						'Month-end close: how long it takes and who reviews it',
					)
				),
				meridian_seed_p( 'A short controls review three months before the examination usually costs less than the extra reporting a lender will demand if the examiner finds gaps.' ),
			),
		),
	);

	return array(
		'pages' => $pages,
		'posts' => $posts,
		'seo'   => meridian_seo_en(),
	);
}

/**
 * Rank Math focus keyword, meta description and, where the page title lacks the keyword, SEO
 * title per seed key (English). The seed stores them as post meta.
 *
 * @return array<string,array<string,string>>
 */
function meridian_seo_en(): array {
	return array(
		'home' => array( 'keyword' => 'tax and compliance advice', 'description' => 'Tax and compliance advice for privately held healthcare and manufacturing companies, from a Chicago firm where a partner leads every engagement.', 'title' => 'Tax and compliance advice in Chicago %sep% %sitename%' ),
		'services' => array( 'keyword' => 'services', 'description' => 'Our services: tax advisory and risk and compliance, two practices that work side by side, with a fixed fee agreed for every stage.', 'title' => 'Services: tax advisory, risk and compliance %sep% %sitename%' ),
		'service-tax' => array( 'keyword' => 'tax advisory', 'description' => 'Tax advisory for privately held companies and their owners: federal and multistate returns, research credits, sales and use tax and IRS examinations.' ),
		'service-risk' => array( 'keyword' => 'risk and compliance', 'description' => 'Risk and compliance work for mid-size companies: control design and testing, SOC 2 readiness, HIPAA risk analysis and outsourced internal audit.' ),
		'industries' => array( 'keyword' => 'industries', 'description' => 'Two industries, known in detail: healthcare providers and manufacturers make up eight in ten of our clients.', 'title' => 'Industries: healthcare and manufacturing %sep% %sitename%' ),
		'industry-health' => array( 'keyword' => 'healthcare', 'description' => 'Healthcare tax and compliance for physician groups, surgery centers, behavioral health and home health agencies, and the billing companies that serve them.', 'title' => 'Healthcare tax and compliance %sep% %sitename%' ),
		'industry-mfg' => array( 'keyword' => 'manufacturing', 'description' => 'Manufacturing tax and controls for private manufacturers: research credits, sales tax on equipment, lender covenants and defense supplier rules.', 'title' => 'Manufacturing tax and controls %sep% %sitename%' ),
		'about' => array( 'keyword' => 'independent Chicago firm', 'description' => 'Meridian Advisory is an independent Chicago firm founded in 2009. Today we are 46 people, and a partner still leads every engagement.', 'title' => 'An independent Chicago firm since 2009 %sep% %sitename%' ),
		'contact' => array( 'keyword' => 'talk to a partner', 'description' => 'Talk to a partner about your tax or compliance question. A partner replies within one business day, and the first conversation is free.', 'title' => 'Talk to a partner %sep% %sitename%' ),
		'privacy' => array( 'keyword' => 'privacy policy', 'description' => 'Our privacy policy: what information this website collects through the contact form, how we use it and the choices you have.' ),
		'insights' => array( 'keyword' => 'insights', 'description' => 'Short notes from our partners on tax, controls and compliance for healthcare and manufacturing companies.' ),
		'insight-section-174' => array( 'keyword' => 'research costs', 'description' => 'Section 174 at year-end: domestic research costs are deductible in the year they are paid again. What that means for your 2026 return.' ),
		'insight-hipaa' => array( 'keyword' => 'HIPAA', 'description' => 'Five findings we see in almost every HIPAA risk analysis for physician groups, surgery centers and behavioral health providers.' ),
		'insight-lender-controls' => array( 'keyword' => 'lender', 'description' => 'What lenders look for in a manufacturer\'s internal controls before a refinancing: inventory counts, receivables, cutoff and segregation of duties.' ),
	);
}
