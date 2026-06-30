@extends('layouts.txec')

@section('title', 'นโยบายความเป็นส่วนตัว — TXEC')

@section('content')
<style>
    /* Premium Privacy Policy Styles */
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.2);
    }
    
    .privacy-page {
        background: #F4F7FB;
        position: relative;
        overflow: hidden;
        font-family: 'Sarabun', sans-serif;
    }

    /* Abstract Background */
    .privacy-page::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        z-index: 0;
    }
    
    .privacy-header {
        text-align: center;
        padding: 120px 20px 80px;
        background: linear-gradient(135deg, var(--navy) 0%, #1a365d 50%, var(--blue) 100%);
        color: white;
        position: relative;
        z-index: 1;
    }
    
    .privacy-header h1 {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 20px;
        letter-spacing: -0.5px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .privacy-header p {
        font-size: 18px;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }
    
    .shield-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .shield-icon svg {
        width: 40px;
        height: 40px;
        stroke: #ffffff;
    }

    .privacy-container {
        max-width: 900px;
        margin: -40px auto 80px;
        position: relative;
        z-index: 2;
        padding: 0 20px;
    }

    .privacy-intro-card {
        background: white;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        border-left: 5px solid var(--blue);
    }
    .privacy-intro-card p {
        font-size: 17px;
        color: #4B5563;
        line-height: 1.8;
        margin-bottom: 16px;
    }
    .privacy-intro-card p:last-child {
        margin-bottom: 0;
    }

    .privacy-section {
        background: white;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        margin-bottom: 24px;
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
    }
    
    .privacy-section:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .section-icon {
        width: 48px;
        height: 48px;
        background: #EFF6FF;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .section-icon svg {
        width: 24px;
        height: 24px;
        stroke: var(--blue);
    }

    .privacy-section h2 {
        font-size: 22px;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
    }

    .privacy-section h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 24px 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .privacy-section h3::before {
        content: '';
        display: block;
        width: 6px;
        height: 6px;
        background: var(--blue);
        border-radius: 50%;
    }

    .privacy-section p {
        font-size: 16px;
        color: #4B5563;
        line-height: 1.8;
        margin-bottom: 16px;
        text-align: justify;
    }
    .privacy-section p:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .privacy-header {
            padding: 100px 20px 60px;
        }
        .privacy-header h1 {
            font-size: 32px;
        }
        .privacy-intro-card, .privacy-section {
            padding: 24px;
        }
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
    }
</style>

<div class="privacy-page">
    
    <div class="privacy-header">
        <div class="shield-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
        </div>
        <h1>นโยบายคุ้มครองข้อมูลส่วนบุคคล</h1>
        <p>หลักปฏิบัติในการดูแลรักษาความปลอดภัยของข้อมูลส่วนบุคคล เพื่อให้คุณใช้งานบริการของเราได้อย่างมั่นใจ</p>
    </div>

    <div class="privacy-container">
        
        <!-- Intro -->
        <div class="privacy-intro-card">
            <p><strong>TXEC</strong> เคารพสิทธิความเป็นส่วนตัวของผู้ใช้ทุกคนที่เข้าเยี่ยมชมเว็บไซต์ของเรา ดังนั้น เราจึงต้องการที่จะชี้แจงให้คุณทราบเกี่ยวกับการใช้งานข้อมูลส่วนบุคคลของคุณ เราขอแนะนำให้คุณอ่านนโยบายคุ้มครองข้อมูลส่วนบุคคลฉบับนี้ เพื่อที่จะได้เรียนรู้และเข้าใจหลักปฏิบัติที่เรายึดถือในการใช้ข้อมูลส่วนตัวของคุณ</p>
            <p>เมื่อคุณส่งข้อมูลส่วนตัวมาให้เรา เราจะถือว่าคุณยินยอมให้เราเปิดเผยข้อมูลเหล่านี้ได้ในกรณีที่จำเป็นและสมควร ดังที่ได้กล่าวไว้ในนโยบายฉบับนี้ ท้ายที่สุดแล้วท่านสมาชิกจะเป็นเจ้าของข้อมูลส่วนตัวของท่านเพียงผู้เดียวเท่านั้น TXEC ไม่มีส่วนรับผิดชอบในข้อมูลส่วนบุคคลของท่านไม่ว่าในกรณีใดๆทั้งสิ้น</p>
        </div>

        <!-- Section 1 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <circle cx="12" cy="12" r="6"></circle>
                        <circle cx="12" cy="12" r="2"></circle>
                    </svg>
                </div>
                <h2>จุดประสงค์ในการรวบรวมข้อมูลเกี่ยวกับตัวคุณ</h2>
            </div>
            <p>เราจะรวบรวมและถือสิทธิ์ทั้งหมดในการใช้ข้อมูลส่วนบุคคล (ได้แก่ ชื่อ อีเมล เบอร์โทรศัพท์ ที่อยู่ และข้อมูลอื่นๆ) เพื่อช่วยในการบริหารจัดการให้ข้อมูลที่คุณต้องการได้อย่างมีประสิทธิภาพมากยิ่งขึ้น ตอบคำถามและข้อสงสัย ดำเนินการตามคำร้องขอที่คุณส่งมาให้เรา และบริหารตามภาระผูกพันภายใต้สัญญาข้อตกลง</p>
            <p>นอกจากนี้เราอาจใช้ข้อมูลของคุณเพื่อประโยชน์ในการดำเนินกิจกรรมทางการตลาดทางตรง หากคุณต้องการให้เราเลิกใช้ข้อมูลเพื่อจุดประสงค์ดังกล่าว โปรดติดต่อเรา และเราจะดำเนินการยกเลิกโดยเร็วที่สุด</p>
            <p>เราจะไม่เปิดเผยข้อมูลส่วนตัวใดๆ ที่จะสามารถระบุตัวตนของคุณได้ โดยไม่ได้รับอนุญาตจากคุณเสียก่อน <strong>ยกเว้น</strong> กรณีที่ทีมงานมีสิทธิตามกฎหมาย หรือจำเป็นต้องเปิดเผยเพื่อจุดประสงค์ในการป้องกันการฉ้อโกง หรือเพื่อความปลอดภัยของบุคลากรและลูกค้าของ TXEC</p>
        </div>

        <!-- Section 2 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                </div>
                <h2>การรวบรวมข้อมูลอื่นที่ไม่ใช่ข้อมูลส่วนบุคคล</h2>
            </div>
            <p>เราอาจเก็บข้อมูลอื่นเกี่ยวกับตัวคุณที่ไม่ใช่ข้อมูลส่วนบุคคลโดยอัตโนมัติ เช่น ข้อมูลเกี่ยวกับเว็บเบราว์เซอร์ที่คุณใช้ท่องอินเทอร์เน็ต หรือเว็บไซต์ที่มีลิงก์ซึ่งคุณใช้เพื่อเข้ามาในเว็บไซต์นี้</p>
            <p>นอกจากนี้ เราอาจจะเก็บข้อมูลรวมหมู่ (เช่น เมืองที่คุณอาศัยอยู่) ข้อมูลนี้จะไม่ระบุตัวตนของคุณ และจะนำมาใช้เพื่อให้เราสามารถให้บริการบนเว็บไซต์นี้อย่างได้ผลตรงตามเป้าหมายเท่านั้น เราอาจส่งข้อมูลรวมหมู่ที่ไม่ใช่ข้อมูลส่วนตัวไปให้บุคคลภายนอกเป็นครั้งคราว เพื่อการนำไปใช้ในส่วนที่เกี่ยวข้องกับเว็บไซต์นี้</p>
        </div>

        <!-- Section 3 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                </div>
                <h2>การปฏิสัมพันธ์ระหว่างคุณกับ TXEC</h2>
            </div>
            <p>TXEC สนใจในความคิดเห็นของคุณ และให้ความสำคัญกับคำติชมจากสมาชิกและผู้เยี่ยมชมเว็บไซต์ของเรา เราอาจเก็บข้อมูลส่วนบุคคลที่คุณเปิดเผยให้เราทราบผ่านช่องทางการติดต่อ ข้อมูลดังกล่าวจะถูกนำไปใช้ตามหลักปฏิบัติภายใต้นโยบายฉบับนี้</p>
            <p>อย่างไรก็ตาม เราไม่สามารถที่จะควบคุมดูแล หรือรับผิดชอบต่อการใช้ข้อมูลส่วนตัวโดยบุคคลภายนอก หรือ องค์กรภายนอก (เช่น Facebook หรือ Google) ซึ่งได้รับข้อมูลจากคุณผ่านทางเว็บไซต์นี้ เราจึงขอแนะนำให้คุณระมัดระวังเกี่ยวกับการเปิดเผยข้อมูลส่วนตัวในลักษณะนี้</p>
        </div>

        <!-- Section 4 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <h2>ความปลอดภัยของข้อมูลส่วนบุคคล</h2>
            </div>
            <p>เราให้ความสำคัญกับข้อมูลส่วนตัวของคุณ และจะใช้มาตรการที่มีประสิทธิภาพเพื่อคุ้มครองข้อมูลของคุณให้ปลอดภัยอยู่เสมอ เราได้ใช้เทคโนโลยี และกำหนดนโยบายต่างๆ ขึ้นมา โดยมีวัตถุประสงค์ที่จะคุ้มครองข้อมูลส่วนตัวของคุณให้ปลอดภัยจากการลักลอบเข้าถึงข้อมูลโดยไม่ได้รับอนุญาต และจากการนำข้อมูลไปใช้ในทางที่ไม่เหมาะสม เราจะใช้เทคโนโลยีใหม่ที่สามารถหาได้ เพื่อปรับปรุงมาตรการเหล่านี้ให้มีประสิทธิภาพมากยิ่งขึ้น</p>
            
            <h3>การปรับปรุงบันทึกข้อมูล</h3>
            <p>เราพยายามที่จะจัดทำข้อมูลเกี่ยวกับตัวคุณให้ถูกต้องที่สุดเท่าที่จะทำได้ หากคุณต้องการที่จะทบทวน เปลี่ยนแปลงแก้ไข หรือลบข้อมูลที่คุณส่งมาให้เรา โปรดติดต่อเราได้ตลอดเวลา</p>
        </div>

        <!-- Section 5 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                    </svg>
                </div>
                <h2>ลิงก์ไปยังเว็บไซต์อื่นๆ</h2>
            </div>
            <p>บนเว็บไซต์ของเราอาจจะมีลิงก์เชื่อมโยงไปยังเว็บไซต์อื่นๆ คุณคงเข้าใจดีว่า เราไม่สามารถที่จะรับผิดชอบต่อนโยบายและวิธีการปฏิบัติเกี่ยวกับการคุ้มครองความเป็นส่วนตัวของเว็บไซต์อื่นๆได้ เนื้อหาและข้อตกลงจะขึ้นอยู่กับเว็บไซต์เหล่านั้น</p>
            <p>เราขอแนะนำให้คุณตรวจสอบนโยบายของแต่ละเว็บไซต์ที่คุณเข้าเยี่ยมชม เพื่อจะได้เข้าใจถึงสิทธิและข้อผูกพันของคุณให้มากยิ่งขึ้น หากคุณมีคำถามหรือข้อกังวลใจใดๆ โปรดติดต่อเจ้าของหรือผู้ควบคุมดูแลเว็บไซต์ดังกล่าวโดยตรง</p>
        </div>

        <!-- Section 6 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"></path>
                        <path d="M8.5 8.5v.01"></path>
                        <path d="M16 12.5v.01"></path>
                        <path d="M12 16v.01"></path>
                        <path d="M11 12.5v.01"></path>
                    </svg>
                </div>
                <h2>นโยบายเกี่ยวกับการใช้งานคุกกี้ (Cookies)</h2>
            </div>
            
            <h3>คุกกี้ คืออะไร?</h3>
            <p>คุกกี้ คือ แฟ้มข้อมูลเล็กๆ ที่เบราว์เซอร์จัดเก็บไว้ในคอมพิวเตอร์หรืออุปกรณ์ของคุณ คุกกี้จะช่วยเบราว์เซอร์ของคุณในการนำทางไปยังส่วนต่างๆ ภายในเว็บไซต์ อย่างไรก็ตาม คุกกี้ไม่สามารถที่จะรวบรวมข้อมูลที่เก็บบันทึกไว้ในคอมพิวเตอร์ หรือในแฟ้มข้อมูลต่างๆ ของคุณได้</p>

            <h3>เหตุผลในการใช้คุกกี้</h3>
            <p>เราใช้คุกกี้เพื่อที่จะได้เรียนรู้เพิ่มเติมว่าคุณมีปฏิสัมพันธ์กับเนื้อหาในเว็บไซต์ของเราอย่างไร และเพื่อช่วยสร้างประสบการณ์ที่ดียิ่งขึ้น คุกกี้จะจดจำประเภทของเบราว์เซอร์ รวมถึงสิ่งที่คุณชอบ เช่น ภาษา และภูมิภาค เพื่อให้การกลับมาเยี่ยมชมเว็บไซต์ครั้งถัดไปสะดวกยิ่งขึ้น</p>

            <h3>การปฏิเสธและการลบทิ้งคุกกี้</h3>
            <p>เราจะไม่ใช้คุกกี้ในการรวบรวมข้อมูลส่วนบุคคลที่สามารถระบุตัวตนของคุณได้ อย่างไรก็ตาม หากคุณไม่ต้องการยอมรับคุกกี้ คุณสามารถปฏิเสธหรือสกัดกั้นได้ โดยเปลี่ยนค่าที่ตั้งไว้ในเบราว์เซอร์ของคุณ โปรดทราบว่าเบราว์เซอร์ส่วนใหญ่จะยอมรับคุกกี้โดยอัตโนมัติ</p>
            <p>ถึงแม้คุณจะปฏิเสธการใช้คุกกี้ คุณก็ยังคงสามารถที่จะเข้าเยี่ยมชมเว็บไซต์ของเราได้ แต่การทำงานบางอย่างบนเว็บไซต์อาจไม่สมบูรณ์เท่าที่ควร</p>
        </div>

        <!-- Section 7 -->
        <div class="privacy-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
                <h2>การเปลี่ยนแปลงแก้ไขนโยบาย</h2>
            </div>
            <p>เราอาจปรับปรุงแก้ไขนโยบายคุ้มครองข้อมูลส่วนบุคคลฉบับนี้เป็นครั้งคราว ในกรณีที่มีการเปลี่ยนแปลงที่สำคัญๆ เกี่ยวกับนโยบายฉบับนี้ และการนำข้อมูลส่วนตัวของคุณไปใช้ เราจะตีพิมพ์ข้อมูลการเปลี่ยนแปลงลงบนหน้าเว็บเพจนี้</p>
            <p style="margin-top: 24px; padding: 16px; background: #F8FAFC; border-radius: 8px; text-align: center; font-weight: 600; color: var(--navy);">
                หากคุณต้องการที่จะติดต่อ TXEC เกี่ยวกับนโยบายคุ้มครองข้อมูลส่วนบุคคลของเรา โปรดติดต่อเราผ่านทาง sosecure.co.th
            </p>
        </div>

    </div>
</div>
@endsection
