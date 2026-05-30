<x-bento-page title="Global Support Center">
    <div style="text-align: center; margin-bottom: 4rem;">
        <div style="background: rgba(37,99,235,0.1); color: var(--accent); padding: 0.4rem 1rem; border-radius: 2rem; width: fit-content; margin: 0 auto 1.5rem auto; font-weight: 700; font-size: 0.75rem; letter-spacing: 1px;">
            <i class="bi bi-truck-front"></i> ENTERPRISE DISPATCH COMMAND
        </div>
        <h1 class="hero-title" style="font-size: clamp(3rem, 4vw, 4rem); margin-bottom: 1rem;">24/7 Global Support</h1>
        <p style="font-size: 1.25rem; color: var(--text-muted); max-width: 600px; margin: 0 auto;">No matter your timezone or severity level, our logistics engineers are standing by to resolve routing conflicts immediately.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 5rem;">
        <div style="background: #111827; color: white; padding: 3rem; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50%; right: -20%; width: 300px; height: 300px; background: rgba(37,99,235,0.3); filter: blur(80px); z-index: 0;"></div>
            <div style="position: relative; z-index: 1;">
                <i class="bi bi-telephone-inbound-fill fs-1 text-primary mb-3 d-block"></i>
                <h3 class="outfit" style="font-weight: 800; font-size: 1.8rem; margin-bottom: 1rem;">Live Critical Dispatch</h3>
                <p style="color: #9ca3af; font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">For severe routing failures, hardware integration failure, or massive weather disruptions requiring immediate manual overrides.</p>
                <div style="font-size: 2.2rem; font-family: 'Outfit'; font-weight: 900; margin-bottom: 1rem;">1-800-RAIL-PULSE</div>
                <div style="display: flex; gap: 1rem; align-items: center; font-size: 0.9rem; font-weight: 600;">
                    <span style="display:inline-block; width:10px; height: 10px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981; animation: pulse 2s infinite;"></span> Current Wait: &lt; 2 Minutes
                </div>
            </div>
        </div>

        <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); padding: 3rem; border-radius: 24px;">
            <i class="bi bi-shield-check fs-1 text-success mb-3 d-block"></i>
            <h3 class="outfit" style="font-weight: 800; font-size: 1.8rem; margin-bottom: 1rem; color: #111827;">Standard SLA Protocol</h3>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 1.5rem; color: var(--text-muted); font-size: 1.1rem;">
                <li style="display: flex; align-items: flex-start; gap: 1rem;">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div><strong style="color: #111827;">Severity 1 (Outage):</strong> 15-Minute initial response.</div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 1rem;">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div><strong style="color: #111827;">Severity 2 (Degradation):</strong> 1-Hour initial response.</div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 1rem;">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div><strong style="color: #111827;">Dedicated Representative:</strong> Continental &amp; Sovereign tiers assigned dedicated engineers.</div>
                </li>
            </ul>
        </div>
    </div>

    <!-- Contact Form Section -->
    <div style="background: white; border: 1px solid rgba(0,0,0,0.05); padding: 4rem; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.03);">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 class="hero-title" style="font-size: 2.5rem; margin-bottom: 0.5rem;">Open a Dispatch Ticket</h2>
            <p style="color: var(--text-muted);">For non-urgent module queries, ERP integrations, or algorithm adjustments.</p>
        </div>
        
        <form action="#" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <label style="display: block; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Full Name</label>
                    <input type="text" style="width: 100%; padding: 1rem; border: 1px solid #d1d5db; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='#d1d5db'" placeholder="e.g. Jane Doe" required>
                </div>
                <div>
                    <label style="display: block; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Work Email</label>
                    <input type="email" style="width: 100%; padding: 1rem; border: 1px solid #d1d5db; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='#d1d5db'" placeholder="jane@railway.com" required>
                </div>
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Severity Level</label>
                <select style="width: 100%; padding: 1rem; border: 1px solid #d1d5db; border-radius: 12px; outline: none; background: white; transition: 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='#d1d5db'">
                    <option>Low - General Query or Feature Request</option>
                    <option>Medium - Minor Bug or Dashboard Issue</option>
                    <option>High - Partial Module Failure</option>
                    <option>Critical - Complete System Stop (Use Phone First)</option>
                </select>
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Detailed Description</label>
                <textarea rows="5" style="width: 100%; padding: 1rem; border: 1px solid #d1d5db; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='#d1d5db'" placeholder="Please describe the issue, error codes, and impacted rakes..." required></textarea>
            </div>
            <button type="submit" class="cta-btn" style="width: 100%; justify-content: center; padding: 1.25rem;">Submit Dispatch Ticket <i class="bi bi-send-fill ms-2"></i></button>
        </form>
    </div>
    
    <style>
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
    </style>
</x-bento-page>
