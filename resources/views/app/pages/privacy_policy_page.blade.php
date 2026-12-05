@extends('layouts.main')

@section('content')
    @include('app.pages.partials.page_title')
    <section class="section">
        <div class="container">
            <div class="row">
                <aside class="col-lg-3 d-none d-lg-block">
                    <nav class="privacy-toc" aria-label="On this page">
                        <h6 class="font-weight-bold">On this page</h6>
                        <ol>
                            <li><a href="#who-we-are">Who we are</a></li>
                            <li><a href="#what-we-collect">What we collect</a></li>
                            <li><a href="#how-we-use-it">How we use it</a></li>
                            <li><a href="#who-we-share-with">Who we share it with</a></li>
                            <li><a href="#cookies">Cookies</a></li>
                            <li><a href="#retention">How long we keep it</a></li>
                            <li><a href="#security">How we protect it</a></li>
                            <li><a href="#your-rights">Your rights</a></li>
                            <li><a href="#children">Children</a></li>
                            <li><a href="#changes">Changes to this policy</a></li>
                            <li><a href="#contact">Contact us</a></li>
                        </ol>
                    </nav>
                </aside>

                <div class="col-lg-9">
                    <article class="privacy-content">
                        <p class="text-muted small">Effective date: {{ $effective_date }}</p>

                        <p>LegiTrack lets you follow Bills in {{ $legislature['body'] }} and take part in public participation by
                            making submissions on them. This policy explains what personal data we collect when you use
                            this site, why we collect it, who we share it with and the rights you have over it. We handle
                            personal data in line with the Constitution of Kenya (Article 31) and the Data Protection Act,
                            2019.</p>

                        <h3 id="who-we-are" class="font-weight-bold">1. Who we are</h3>
                        <p>This site is the public portal of LegiTrack, a legislative tracking and public participation
                            system. In this policy, "we", "us" and "our" mean the LegiTrack service, and "you" means anyone
                            who visits the site or creates an account.</p>

                        <h3 id="what-we-collect" class="font-weight-bold">2. What we collect</h3>
                        <p><strong>When you browse.</strong> You can read Bills, publications and downloads without an
                            account. When you do, our servers record standard technical information such as your IP
                            address, browser type and the pages you request. We use this to run and secure the site.</p>

                        <p><strong>When you create an account.</strong> We ask for:</p>
                        <ul>
                            <li>your first and last name;</li>
                            <li>your email address and mobile number;</li>
                            <li>your national ID number;</li>
                            <li>your county, sub-county and ward;</li>
                            <li>a password, which we store only in encrypted (hashed) form.</li>
                        </ul>
                        <p>Where identity verification is switched on, we use your national ID number to confirm your
                            identity against the government population register (IPRS), and we take your name from that
                            record.</p>

                        <p><strong>When you make a submission on a Bill.</strong> We collect what you write, whether you
                            support the Bill, oppose it or propose changes, the clause you refer to (if any), and, if you are
                            submitting for an organisation, the organisation's name. Each submission gets a tracking
                            number.</p>

                        <p><strong>When you follow a Bill.</strong> We record which Bills you follow so we can email you
                            when they move or open for public comment.</p>

                        <p><strong>When you contact us.</strong> We collect your name, email address, subject and
                            message.</p>

                        <h3 id="how-we-use-it" class="font-weight-bold">3. How we use it</h3>
                        <p>We use your personal data to:</p>
                        <ul>
                            <li>create and manage your account and let you sign in;</li>
                            <li>confirm that submissions come from real people, so public participation can be trusted;
                            </li>
                            <li>deliver your submissions to {{ $legislature['body'] }} and the committee considering the Bill;</li>
                            <li>send you confirmation emails, Bill updates you asked for, and replies to your messages;</li>
                            <li>produce statistics on participation, for example by county, which do not identify you;</li>
                            <li>keep the site secure and prevent abuse and spam;</li>
                            <li>meet our legal obligations.</li>
                        </ul>
                        <p>Our legal bases are your consent, which you give when you register, submit or follow a Bill;
                            the performance of a task carried out in the public interest, namely facilitating public
                            participation under Articles 118 and 196 of the Constitution; and compliance with the law.</p>
                        <p>We do not sell your personal data, and we do not use it for advertising.</p>

                        <h3 id="who-we-share-with" class="font-weight-bold">4. Who we share it with</h3>
                        <ul>
                            <li><strong>{{ ucfirst($legislature['body']) }} and its committees.</strong> Your submissions, with your name, are sent
                                to the House and committee considering the Bill. They may be included in committee
                                reports, which are public documents.</li>
                            <li><strong>Identity verification.</strong> Where verification is on, your national ID number
                                is checked against the government population register.</li>
                            <li><strong>Service providers.</strong> Companies that host the site or send our emails process
                                data for us under contract, and only on our instructions.</li>
                            <li><strong>Authorities.</strong> We disclose data when the law requires it, for example under
                                a court order.</li>
                        </ul>
                        <p>Your national ID number, mobile number and email address are never published on this site.</p>

                        <h3 id="cookies" class="font-weight-bold">5. Cookies</h3>
                        <p>We use only the cookies the site needs to work: a session cookie that keeps you signed in, and a
                            security cookie that protects forms from cross-site request forgery. We do not use advertising
                            or tracking cookies.</p>

                        <h3 id="retention" class="font-weight-bold">6. How long we keep it</h3>
                        <p>We keep your account data while your account is open. Submissions form part of the public
                            participation record for a Bill and are kept as long as {{ $legislature['body'] }} needs that record. Contact
                            messages and server logs are kept only as long as needed to deal with them and to keep the site
                            secure. When data is no longer needed, we delete it or make it anonymous.</p>

                        <h3 id="security" class="font-weight-bold">7. How we protect it</h3>
                        <p>We use encrypted connections (HTTPS), hashed passwords, access controls and monitoring to protect
                            your data. No system is completely secure, but if a breach puts your data at risk, we will notify
                            the Office of the Data Protection Commissioner and, where required, you.</p>

                        <h3 id="your-rights" class="font-weight-bold">8. Your rights</h3>
                        <p>Under the Data Protection Act, 2019, you have the right to:</p>
                        <ul>
                            <li>be told how your data is used, which is what this policy does;</li>
                            <li>get a copy of the personal data we hold about you;</li>
                            <li>have wrong or incomplete data corrected;</li>
                            <li>have your data deleted, where we have no legal reason to keep it;</li>
                            <li>object to, or ask us to restrict, how we use your data;</li>
                            <li>withdraw your consent at any time. You can stop following a Bill from the link in any
                                update email.</li>
                        </ul>
                        <p>To use any of these rights, email us at the address below. We will reply within the time the
                            law allows. If you are not satisfied with our reply, you can complain to the
                            <a href="https://www.odpc.go.ke" target="_blank" rel="noopener">Office of the Data Protection
                                Commissioner</a>.</p>

                        <h3 id="children" class="font-weight-bold">9. Children</h3>
                        <p>Accounts are for people aged 18 or over who hold a national ID. We do not knowingly collect
                            personal data from children.</p>

                        <h3 id="changes" class="font-weight-bold">10. Changes to this policy</h3>
                        <p>We may update this policy when the service or the law changes. We will change the effective
                            date at the top of this page, and tell account holders by email about any significant change.
                        </p>

                        <h3 id="contact" class="font-weight-bold">11. Contact us</h3>
                        <p>For questions about this policy or your data, email
                            <a href="mailto:{{ $contact_email }}">{{ $contact_email }}</a> or use our
                            <a href="{{ route('contact-us') }}">contact form</a>.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .privacy-toc {
            position: sticky;
            top: 100px;
            border-left: 3px solid var(--lt-sky, #5c9fd2);
            padding-left: 16px;
        }

        .privacy-toc ol {
            padding-left: 18px;
            margin: 0;
        }

        .privacy-toc li {
            margin-bottom: 6px;
            font-size: 14px;
        }

        .privacy-content h3 {
            margin-top: 2rem;
            margin-bottom: 0.75rem;
            font-size: 1.35rem;
            scroll-margin-top: 100px;
        }

        .privacy-content ul {
            padding-left: 20px;
            margin-bottom: 1rem;
        }

        .privacy-content li {
            margin-bottom: 6px;
        }
    </style>
@endpush
