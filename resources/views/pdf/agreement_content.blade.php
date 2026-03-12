@php
$today = $loan->loan_date ? $loan->loan_date->format('d-m-Y') : now()->format('d-m-Y');
@endphp

<style>
    @font-face {
        font-family: 'Noto Sans Devanagari';
        src: url('{{ storage_path("fonts/NotoSansDevanagari.ttf") }}') format('truetype');
    }

    body {
        font-family: Arial, sans-serif;
    }

    .agreement-wrapper {
        font-family: Arial, sans-serif;
        font-size: 6pt;
        color: #000;
        line-height: 1.3;
        padding-top: 25px;
    }
    /* .agreement-wrapper { font-family: Arial, sans-serif; font-size: 7.5pt; color: #000; line-height: 1.3; } */
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .bold { font-weight: bold; }
    .uppercase { text-transform: uppercase; }
    .underline { text-decoration: underline; }
    
    .agreement-title { font-size: 11pt; font-weight: bold; text-align: center; margin-top: 10px; margin-bottom: 5px; }
    .terms-section { margin-top: 10px; text-align: justify; }
    .term-row { margin-bottom: 4px; display: table; width: 100%; }
    .term-num { display: table-cell; width: 20px; vertical-align: top; font-weight: bold; }
    .term-text { display: table-cell; vertical-align: top; }
    .hindi-text-title { font-size: 11pt;  text-align: center; margin-top: 10px; margin-bottom: 5px; font-family: 'Noto Sans Devanagari', sans-serif; }
    .hindi-text { font-family: 'Noto Sans Devanagari', sans-serif; }
    
    .signature-row { margin-top: 20px; }
    .sig-col { width: 45%; float: left; }
    .sig-col.right { float: right; text-align: right; }
    .sig-box { border-top: 1px solid #000; margin-top: 30px; padding-top: 5px; width: 150px; display: inline-block; text-align: center; }
    
    .clearfix { clear: both; }
    
    .acknowledgement-box { margin-top: 20px; border: 1px solid grey; padding: 10px; }
    
</style>

<div class="agreement-wrapper">
    <div class="agreement-title">LOAN AGREEMENT</div>
    <div class="text-center bold" style="font-size: 9pt;">Terms & Conditions for Loan</div>

    <div class="terms-section">
        <div class="term-row">
            <div class="term-num">1.</div>
            <div class="term-text">The Loan will carry a fixed rate of Interest in the demand promissory note executed by the Borrower in this regards as appearing above and incidental charges as fixed by the company and intimated to the borrower from time to time. For this purpose 360 days constitute a year.</div>
        </div>
        <div class="term-row">
            <div class="term-num">2.</div>
            <div class="term-text">The rate of interest is arrived at through Trusted Gold Key Finance interest rate model which takes in to account relevant factors such as cost of fund, transaction cost, risk premium and expected minimum return on equity. We take a comprehensive approach to the gradation of risk that does not discriminate between classes of borrower, but rather tailors the interest rate to each loan.</div>
        </div>
        <div class="term-row">
            <div class="term-num">3.</div>
            <div class="term-text">Penal interest will be charged on principle outstanding on all overdue accounts. The company reserves the rights to change or amend the penal interest rate anytime at its sole discretion.</div>
        </div>
        <div class="term-row">
            <div class="term-num">4.</div>
            <div class="term-text">Notwithstanding anything mentioned above company reserves its right to change rate of interest, add modify any other interest charges, fees etc during the life of the loan.</div>
        </div>
        <div class="term-row">
            <div class="term-num">5.</div>
            <div class="term-text">Penalty charges may vary as per the scheme opted by Borrower.</div>
        </div>
        <div class="term-row">
            <div class="term-num">6.</div>
            <div class="term-text">Processing fees, Renewal and other transaction charges as applicable as per the schemes.</div>
        </div>
        <div class="term-row">
            <div class="term-num">7.</div>
            <div class="term-text">The company shall have the right to recall the loan at any time before the expiry of the period for which the loan is sanctioned including any opinion of the company the loan has been availed through misrepresentation of facts. It so demanded the borrower has to clear the entire loan together with interest and redeem the pledged gold.</div>
        </div>
        <div class="term-row">
            <div class="term-num">8.</div>
            <div class="term-text">The borrower further agrees that it shall be bound by all the conditions including the loan details and in the event of a default and/or breach of the terms and conditions, company shall have a rights of redressal from court of law or other appropriate forum.</div>
        </div>
        <div class="term-row">
            <div class="term-num">9.</div>
            <div class="term-text">The address for all communication shall be the one furnished in the application form. Any changes in address and other contact details need to be intimated in writing and under acknowledgment from the company.</div>
        </div>
        <div class="term-row">
            <div class="term-num">10.</div>
            <div class="term-text">The borrower has no objection to receiving SMS/Call for interest payment reminders.</div>
        </div>
        <div class="term-row">
            <div class="term-num">11.</div>
            <div class="term-text">The borrower agrees and authorises the company to contact / communicate on the various product / services offered by us.</div>
        </div>
        <div class="term-row">
            <div class="term-num">12.</div>
            <div class="term-text">The borrower represents and confirms that he/she has been read out and explained in the language known to him/her the content of the loan document and all other documents incident to availing the loan.</div>
        </div>
        <div class="term-row">
            <div class="term-num">13.</div>
            <div class="term-text">The borrower confirms to have received a copy of the mentioned loan agreement and condition.</div>
        </div>
        <div class="term-row">
            <div class="term-num">14.</div>
            <div class="term-text">If payment due as per the agreed terms is not made within the specified time frame, the company shall have the right to sell the ornaments by auction at any time post the auction notice being served to the Borrower. Net proceed from such sale will be allocated to the entire amount due to the company in respect of the loan. If there is any surplus on such sale, the company shall have the right to appropriate such surplus towards any other liability of the borrower on any account, in case of any loss in the auction, the borrower undertakes to make good the same to the company.</div>
        </div>
        <div class="term-row">
            <div class="term-num">15.</div>
            <div class="term-text">The company shall initiate the auction after giving borrower a time of 7 days to meet the margin, which the borrower agrees as reasonable time. The auction will be announced to the public by way of the issue of the advertisement in newspaper.</div>
        </div>
        <div class="term-row">
            <div class="term-num">16.</div>
            <div class="term-text">The Jewellery pledge is the absolute property of the borrower, no other person is having any right, interest or claim over the same and the borrower has the absolute right to pledge them. In the event of any defect in the title to the jewellery, the borrower shall indemnify the company of all harm, cost and consequences.</div>
        </div>
        <div class="term-row">
            <div class="term-num">17.</div>
            <div class="term-text">Auction Admin Charges : Rs 3000; Charges for Notice : Rs 100 Per Notice.</div>
        </div>
        <div class="term-row">
            <div class="term-num">18.</div>
            <div class="term-text">By sanctioning the loan, company does not confirm or accept the carat purity of the gold ornaments pledged. In case company find that the pledged gold ornaments is spurious in nature, the borrower is bound by such findings and undertakes to repay the loan and interest immediately failing which company has the right to initiate legal proceeding to recover such losses.</div>
        </div>
        <div class="term-row">
            <div class="term-num">19.</div>
            <div class="term-text">Gold Shall be released to borrower only after submission of Original pledge document.</div>
        </div>
        <div class="term-row">
            <div class="term-num">20.</div>
            <div class="term-text">The Borrower or his authorized representative should bring the Gold Loan Receipt every time when he/she makes payment of principle/interest and it has to be surrendered to the company at the time of final payment.</div>
        </div>
        <div class="term-row">
            <div class="term-num">21.</div>
            <div class="term-text">The Company, if required, shall also have the absolute right to give as a security all documents, deeds or ornament given as security for this loan transaction to borrow money/ avail loan without prejudice To the rights of the Borrower.</div>
        </div>
        <div class="term-row">
            <div class="term-num">22.</div>
            <div class="term-text">The Borrower Shall not use the loan availed for any illegal activity.</div>
        </div>
        <div class="term-row">
            <div class="term-num">23.</div>
            <div class="term-text">The Company be free to independently appraise the purity of the ornament by using any method including filing / cutting and if at any point of time the Company finds that the pledged gold ornaments are of less than 22 carat purity or spurious in nature, the Borrower is bound by such findings of the company and liable to repay the loan and interest immediately and to make good the loss to the company, if any, failing which, the Company has the right to initiate appropriate legal proceedings to recover such losses.</div>
        </div>
        <div class="term-row">
            <div class="term-num">24.</div>
            <div class="term-text">Any remittance on this loan account will be adjusted first against the charges/expenses, then interest and balance if any towards the principal.</div>
        </div>
        <div class="term-row">
            <div class="term-num">25.</div>
            <div class="term-text">In case the interest or the principal is not repaid within the due date or earlier as demanded, company has the right to initiate legal proceedings / auction the gold to set off the dues towards loan amount, interest and charges. If the amount thus recovered is insufficient to cover the due amount, the shortfall will be recovered from the borrower personally or from his other personal assets.</div>
        </div>
        <div class="term-row">
            <div class="term-num">26.</div>
            <div class="term-text">If the payment due date falls on a holiday/Sunday then kindly make the payment one day prior.</div>
        </div>
        <div class="term-row">
            <div class="term-num">27.</div>
            <div class="term-text">The Borrower acknowledges and confirm having received a copy of the pledge document and understood the terms and conditions of pledge documents.</div>
        </div>
    </div>

    <div class="signature-row">
        <div class="sig-col">
            <div class="sig-box">Borrower Signature</div>
        </div>
        <div class="sig-col right">
            <div class="bold">Date: {{ $today }}</div>
        </div>
        <div class="clearfix"></div>
    </div>

   

    <div class="hindi-text-title">नियम एवं शर्तें</div>

    <div class="terms-section hindi-text">
        <div class="term-row">
            <div class="term-num">1.</div>
            <div class="term-text">ऋण पर उधारकर्ता द्वारा इस संबंध में दिए गए मांग वचन पत्र के अनुसार ब्याज की एक निश्चित दर होगी, जैसा कि ऊपर दिखाया गया है और आकस्मिक शुल्क भी तय किए गए हैं। कंपनी द्वारा और समय-समय पर उधारकर्ता को सूचित किया जाता है। इस उद्देश्य से वर्ष में 360 दिन बनाये गये।</div>
        </div>
        <div class="term-row">
            <div class="term-num">2.</div>
            <div class="term-text">ब्याज दर ट्रस्टेड गोल्ड की ब्याज दर मॉडल के माध्यम से निकाली जाती है जो फंड की लागत, लेनदेन लागत, जोखिम जैसे प्रासंगिक कारकों को ध्यान में रखती है। इक्विटी पर प्रीमियम और अपेक्षित न्यूनतम रिटर्न। हम जोखिम के वर्गीकरण के लिए एक व्यापक दृष्टिकोण अपनाते हैं जो उधारकर्ता के वर्गों के बीच भेदभाव नहीं करता है, बल्कि प्रत्येक ऋण पर ब्याज दर बढ़ा देता है।</div>
        </div>
        <div class="term-row">
            <div class="term-num">3.</div>
            <div class="term-text">सभी अतिदेय खातों पर बकाया मूलधन पर दंडात्मक ब्याज लगाया जाएगा। कंपनी इसमें परिवर्तन या संशोधन करने का अधिकार सुरक्षित रखती है दंडात्मक ब्याज दर किसी भी समय अपने विवेक पर निर्भर करती है।</div>
        </div>
        <div class="term-row">
            <div class="term-num">4.</div>
            <div class="term-text">ऊपर बताई गई किसी भी बात को ध्यान में रखते हुए कंपनी जीवन के दौरान ब्याज दर में बदलाव करने, किसी अन्य ब्याज शुल्क, शुल्क आदि को संशोधित करने का अधिकार सुरक्षित रखती है। ऋण का.</div>
        </div>
        <div class="term-row">
            <div class="term-num">5.</div>
            <div class="term-text">उधारकर्ता द्वारा चुनी गई योजना के अनुसार जुर्माना शुल्क भिन्न हो सकते हैं।</div>
        </div>
        <div class="term-row">
            <div class="term-num">6.</div>
            <div class="term-text">योजनाओं के अनुसार लागू प्रोसेसिंग शुल्क, नवीनीकरण और अन्य लेनदेन शुल्क।</div>
        </div>
        <div class="term-row">
            <div class="term-num">7.</div>
            <div class="term-text">कंपनी को उस अवधि की समाप्ति से पहले किसी भी समय ऋण वापस लेने का अधिकार होगा जिसके लिए ऋण स्वीकृत किया गया है, जिसमें कंपनी की राय भी शामिल है। तथ्यों को गलत तरीके से प्रस्तुत कर ऋण लिया गया है। इसमें मांग की गई कि उधारकर्ता को ब्याज सहित पूरा ऋण चुकाना होगा और गिरवी रखा सोना छुड़ाना होगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">8.</div>
            <div class="term-text">उधारकर्ता इस बात से सहमत है कि वह ऋण विवरण सहित सभी शर्तों से बंधा होगा और डिफ़ॉल्ट और/या नियमों और शर्तों के उल्लंघन की स्थिति में, कंपनी को अदालत या अन्य उचित मंच से निवारण का अधिकार होगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">9.</div>
            <div class="term-text">सभी संचार के लिए पता वही होगा जो आवेदन पत्र में दिया गया है। पते और अन्य संपर्क विवरण में कोई भी बदलाव लिखित रूप में सूचित किया जाना चाहिए कंपनी से पावती के तहत.</div>
        </div>
        <div class="term-row">
            <div class="term-num">10.</div>
            <div class="term-text">उधारकर्ता को ब्याज भुगतान अनुस्मारक के लिए एसएमएस/कॉल प्राप्त करने में कोई आपत्ति नहीं है।</div>
        </div>
        <div style="page-break-before: always;"></div>
        
        <div class="term-row" style="padding-top: 30px;">
            <div class="term-num">11.</div>
            <div class="term-text">उधारकर्ता सहमत है और कंपनी को हमारे द्वारा प्रस्तावित विभिन्न उत्पाद/सेवाओं पर संपर्क/संचार करने के लिए अधिकृत करता है।</div>
        </div>
        <div class="term-row">
            <div class="term-num">12.</div>
            <div class="term-text">उधारकर्ता प्रतिनिधित्व करता है और पुष्टि करता है कि उसे ऋण दस्तावेज़ की सामग्री और अन्य सभी भाषाएं पढ़ी और समझाई गई हैं। ऋण प्राप्त करने के लिए दस्तावेज़ घटना</div>
        </div>
        <div class="term-row">
            <div class="term-num">13.</div>
            <div class="term-text">उधारकर्ता उल्लिखित ऋण समझौते और शर्त की एक प्रति प्राप्त करने की पुष्टि करता है।</div>
        </div>
        <div class="term-row">
            <div class="term-num">14.</div>
            <div class="term-text">यदि सहमत शर्तों के अनुसार देय भुगतान निर्दिष्ट समय सीमा के भीतर नहीं किया जाता है, तो कंपनी को किसी भी समय नीलामी द्वारा आभूषण बेचने का अधिकार होगा। उधारकर्ता को नीलामी नोटिस भेजा जा रहा है। ऐसी बिक्री से प्राप्त शुद्ध आय को ऋण के संबंध में कंपनी को देय पूरी राशि में आवंटित किया जाएगा। अगर वहाँ होता ऐसी बिक्री पर कोई भी अधिशेष, किसी भी नुकसान की स्थिति में, कंपनी को किसी भी खाते पर उधारकर्ता की किसी भी अन्य देनदारी के लिए ऐसे अधिशेष को विनियोजित करने का अधिकार होगा नीलामी में, उधारकर्ता कंपनी को इसकी भरपाई करने का वचन देता है।</div>
        </div>
       
        <div class="term-row">
            <div class="term-num">15.</div>
            <div class="term-text">कंपनी उधारकर्ता को मार्जिन पूरा करने के लिए 7 दिनों का समय देने के बाद नीलामी शुरू करेगी, जिसे उधारकर्ता उचित समय के रूप में स्वीकार करता है। नीलामी होगी अखबार में विज्ञापन जारी कर जनता को इसकी घोषणा की गई।</div>
        </div>
        <div class="term-row">
            <div class="term-num">16.</div>
            <div class="term-text">आभूषण प्रतिज्ञा उधारकर्ता की पूर्ण संपत्ति है, किसी अन्य व्यक्ति का उस पर कोई अधिकार, ब्याज या दावा नहीं है और उधारकर्ता का पूर्ण अधिकार है उन्हें गिरवी रखने का अधिकार. आभूषण के स्वामित्व में किसी भी दोष की स्थिति में, उधारकर्ता कंपनी को सभी नुकसान, लागत और परिणामों की क्षतिपूर्ति करेगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">17.</div>
            <div class="term-text">नीलामी व्यवस्थापक शुल्क: 3000 रुपये; नोटिस के लिए शुल्क: 100 रुपये प्रति नोटिस।</div>
        </div>
        <div class="term-row">
            <div class="term-num">18.</div>
            <div class="term-text">ऋण स्वीकृत करके, कंपनी गिरवी रखे गए सोने के आभूषणों की कैरेट शुद्धता की पुष्टि या स्वीकार नहीं करती है। यदि कंपनी को पता चलता है कि सोने के आभूषण गिरवी रखे गए हैं प्रकृति में नकली, उधारकर्ता ऐसे निष्कर्षों से से बंधा हुआ है और तुरंत ऋण और ब्याज चुकाने का वचन देता है, अन्यथा किस कंपनी को कानूनी पहल करने का अधिकार है इस तरह के नुकसान की भरपाई के लिए आगे बढ़ें।</div>
        </div>
        <div class="term-row">
            <div class="term-num">19.</div>
            <div class="term-text">मूल गिरवी दस्तावेज़ जमा करने के बाद ही उधारकर्ता को सोना जारी किया जाएगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">20.</div>
            <div class="term-text">उधारकर्ता या उसके अधिकृत प्रतिनिधि को हर बार मूलधन/ब्याज का भुगतान करते समय गोल्ड लोन रसीद लानी चाहिए और इसे अंतिम भुगतान के समय कंपनी को सौंपना होगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">21.</div>
            <div class="term-text">यदि आवश्यक हो, तो कंपनी को बिना किसी पूर्वाग्रह के धन उधार लेने/ऋण प्राप्त करने के लिए इस ऋण लेनदेन के लिए सुरक्षा के रूप में दिए गए सभी दस्तावेजों, कार्यों या आभूषणों को सुरक्षा के रूप में देने का पूर्ण अधिकार होगा। उधारकर्ता के अधिकारों के लिए.</div>
        </div>
        <div class="term-row">
            <div class="term-num">22.</div>
            <div class="term-text">उधारकर्ता किसी भी गैरकानूनी गतिविधि के लिए लिए गए ऋण का उपयोग नहीं करेगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">23.</div>
            <div class="term-text">कंपनी फाइलिंग/कटिंग सहित किसी भी विधि का उपयोग करके आभूषण की शुद्धता का स्वतंत्र रूप से मूल्यांकन करने के लिए स्वतंत्र है और यदि किसी भी समय कंपनी को पता चलता है कि गिरवी रखे गए सोने के आभूषण कम कीमत के हैं 22 कैरेट की शुद्धता या प्रकृति में नकली होने पर, उधारकर्ता कंपनी के ऐसे निष्कर्षों से बंधा हुआ है और ऋण और ब्याज को तुरंत चुकाने के लिए उत्तरदायी है और कंपनी को होने वाले नुकसान की भरपाई करने के लिए, यदि कोई हो, ऐसा न करने पर, कंपनी को ऐसे नुकसान की भरपाई के लिए उचित कानूनी कार्यवाही शुरू करने का अधिकार है।</div>
        </div>
        <div class="term-row">
            <div class="term-num">24.</div>
            <div class="term-text">इस ऋण खाते पर किसी भी प्रेषण को पहले शुल्कों/खर्चों के विरुद्ध समायोजित किया जाएगा, फिर ब्याज और शेष राशि, यदि कोई हो, के विरुद्ध मूलधन के रूप में समायोजित किया जाएगा।</div>
        </div>
        <div class="term-row">
            <div class="term-num">25.</div>
            <div class="term-text">यदि ब्याज या मूलधन का भुगतान नियत तिथि के भीतर या मांग के अनुसार पहले नहीं किया जाता है, तो कंपनी को कानूनी कार्यवाही शुरू करने / सोने की नीलामी करने का अधिकार है। ऋण राशि, ब्याज और शुल्क की बकाया राशि से छूट। यदि इस प्रकार वसूल की गई राशि देय राशि को कवर करने के लिए अपर्याप्त है, तो कमी की वसूली की जाएगी उधारकर्ता व्यक्तिगत रूप से या उसकी अन्य व्यक्तिगत संपत्तियों से।</div>
        </div>
        <div class="term-row">
            <div class="term-num">26.</div>
            <div class="term-text">यदि भुगतान की देय तिथि छुट्टी/रविवार के दिन पड़ती है तो कृपया भुगतान एक दिन पहले करें।</div>
        </div>
        <div class="term-row">
            <div class="term-num">27.</div>
            <div class="term-text">उधारकर्ता प्रतिज्ञा दस्तावेज़ की एक प्रति प्राप्त करने और प्रतिज्ञा दस्तावेजों के नियमों और शर्तों को समझने की पुष्टि करता है।</div>
        </div>
    </div>

    <div class="acknowledgement-box">
        I hereby acknowledge receiving disbursement of the loan account number <strong>{{ $loan->loan_no }}</strong>.<br>
        I agree to the above mentioned terms & Conditions.
    </div>

    <div class="signature-row">
        <div class="sig-col">
            <div class="sig-box">Borrower Signature</div>
        </div>
        <div class="sig-col right">
            <div class="bold">Date: {{ $today }}</div>
        </div>
        <div class="clearfix"></div>
    </div>

   
    <div class="letter-authority-section" style="font-family: Arial, sans-serif; font-size: 6pt; margin-top: 20px;">
        <div class="text-center underline bold" style="font-size: 11pt; margin-bottom: 20px;">LETTER OF AUTHORITY</div>

        <div style="margin-bottom: 20px;">
            <div class="bold">From,</div>
            <div class="bold">{{ strtoupper($loan->customer->name) }}</div>
            <div>{{ $loan->customer->kyc_details['residential_address'] ?? '-' }}</div>
        </div>

        <div style="margin-bottom: 20px;">
            <div class="bold">To,</div>
            <div class="bold">TRUSTED GOLD KEY FINANCE</div>
            <div>Shop No-10, Building No-2, Vidhata chsl,</div>
            <div>Golden Nest Phase - 3, Mira Bhayander</div>
            <div>Bhayander (East), Thane - 401105</div>
        </div>

        <div style="margin-bottom: 20px;">
            Dear Sir/Madam
        </div>

        <div style="text-align: justify; line-height: 1.5; margin-bottom: 20px;">
            This has reference to the Gold Ornament/articles pledge by me to you having a Gross Weight of <span class="bold">{{ number_format($loan->goldPacket->gross_weight, 3) }}</span> grms for availing an advance of rupees <span class="bold">{{ number_format($loan->loan_amount, 2) }}</span> From you. I/we hereby declared that the said Gold ornaments/articles exclusively belongs to me and I have handed over possession to you as a pledge of those ornaments.
        </div>

        <div style="text-align: justify; line-height: 1.5; margin-bottom: 30px;">
            In the above respect, I/we agree and authorise you to apply for, obtain and avail loan from any Bank or financial institution by a further pledge of the said gold ornaments/articles and I/we hereby give unconditional authority to you to offer the said Gold ornaments/articles in your capacity as the ostansible owner of the same as security for such loans to be applied for/ availed by you and to authorise such bank/Financial Institution to sell the said pledge gold ornaments/articles in public auction or by way of private treaty to recover the amount of dues outstanding Under such pledge/loan.
        </div>

        <table width="100%" style="margin-top: 20px;">
            <tr>
                <td width="55%">
                    <table style="width: 100%; border-collapse: collapse; font-size: 8pt;">
                        <tr>
                            <td style="border: 1px solid grey; padding: 6px; font-weight: bold; width: 35%;">Date</td>
                            <td style="border: 1px solid grey; padding: 6px;">{{ $today }}</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid grey; padding: 6px; font-weight: bold;">Customer Name</td>
                            <td style="border: 1px solid grey; padding: 6px;">{{ strtoupper($loan->customer->name) }}</td>
                        </tr>
                    </table>
                </td>
                <td width="5%"></td>
                <td width="40%" valign="bottom" style="text-align: right;">
                    <div style="border: 1px solid grey; height: 80px; position: relative;">
                        <div style="position: absolute; bottom: 5px; width: 100%; text-align: center; font-weight: bold; font-size: 7.5pt;">Signature of the Customer</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- AFFIDAVIT SECTION -->
    <div style="page-break-before: always;"></div>
    
    <!-- Space for Stamp Printing (Approx 65% of page) -->
    <div style="height: 650px;"></div>

    <div class="affidavit-section" style="font-family: Arial, sans-serif; font-size: 8pt; line-height: 1.4; padding-top: 15px;">
        <div class="text-center bold underline" style="font-size: 10pt; margin-bottom: 15px;">AFFIDAVIT CUM UNDERTAKING FOR LOAN AGAINST PLEDGED ORNAMENTS</div>
        
        <div style="margin-bottom: 10px; text-align: justify;">
            I /We <span class="bold">{{ strtoupper($loan->customer->name) }}</span>, having Pan No. <span class="bold">{{ $loan->customer->pan_number ?? '_________________' }}</span> & 
            Aadhar No. <span class="bold">{{ $loan->customer->aadhaar_number ?? '_________________' }}</span>, aged about <span class="bold">{{ $loan->customer->age ?? '_____' }}</span> years, an Indian inhabitant, having address at 
            <span class="bold">{{ $loan->customer->kyc_details['residential_address'] ?? '_____________________________________________________________________________________' }}</span>, 
            do hereby state solemn affirmation as under:
        </div>

        <div style="text-align: justify;">
            1. That I/We am/are the true owner of the gold ornaments as specified in <span class="bold"><I><u>Annexure-I</u></I></span>.<br>
            2. That I / we states that we have the sufficient evidence / proof to show the ownership of the said gold ornaments.<br>
            3. I/we hereby state that said gold ornaments are my / our own property which is neither stolen or taken illegally from anyone in any manner.<br>
            4. I/we hereby state that, if said gold ornaments shall be found to be stolen or taken illegally from anyone, then Trusted Gold Key Finance shall take appropriate criminal action against me / us at my /our own risk, cost and consequences and Trusted Gold Key Finance shall not be liable for any action from any third party or authority.<br>
            5. I/we state that said gold ornaments are free from all third-party encumbrances, rights, title and interest.<br>
            6. I/we state that I/ We do not have any objection if said gold ornaments be pledged with TRUSTED GOLD KEY FINANCE (TGK) having its address at Shop No- 10, Bldg - 2, Vidhata CHSL, Golden Nest Phase - 3, Mira Bhayander, Bhayander East - 401105. That the Trusted Gold Key Finance have sole rights, title and interest on said gold ornaments by way of pledge.<br>
            7. I/We state that I/we do not have any objection if Trusted Gold Key Finance is selling the said pledged gold ornaments to any third party through private treaty or any other mode to recover the outstanding loan amount.<br>
            8. I / we hereby state that the receipt submitted to Trusted Gold Key Finance is original and true.<br>
            9. I/we do hereby state that I have request / applied for loan against the said gold ornaments to be pledged with Trusted Gold Key Finance.<br>
            10. I/we hereby keeping the said gold ornaments with Trusted Gold Key Finance for loan amount of Rs. <span class="bold">{{ number_format($loan->loan_amount, 2) }}</span> /-<br>
            11. I further states that I/we with our own consent without any influence keeping the said gold ornament with Trusted Gold Key Finance as detailed in <span class="bold"><I><u>Annexure-I</u></I></span>.<br>
            12. I/we do hereby state that I/we have received sum of Rs. <span class="bold">{{ number_format($loan->loan_amount, 2) }}</span> (Cash Rs. <span class="bold">{{ number_format($loan->payment_cash, 2) }}</span>, Bank Rs. <span class="bold">{{ number_format($loan->payment_bank, 2) }}</span>) vide <span class="bold">SUM OF RS. @numberToWords($loan->loan_amount)</span> towards pledged of said gold ornaments.
        </div>    
        <div style="page-break-before: always;"></div>
        <div style="margin-top: 20px; text-align: justify;">
            
            13. I/we state that the quality of pledged gold ornaments is pure and duly marketable in nature.<br>
            14. I/we here by state that I / we shall be bound by all the terms and conditions of the Trusted Gold Key Finance and such terms and conditions of the Trusted Gold Key Finance in each term which is undisputed to me/us.<br>
            15. I/we state that I/we understand and agree to pay the loan processing fees, interest, late payment charges, default interest and other charges for delay in repayment of loan and/or its installments to the Trusted Gold Key Finance from the date of said loan.<br>
            16. I/we state that if any point of time it is found by the Trusted Gold Key Finance that the gold ornaments pledge by me/us with the Trusted Gold Key Finance are of spurious or substandard nature then Trusted Gold Key Finance, at its sole discretion, shall have all its right to initiate appropriate legal proceedings both civil and criminal against me/us towards the recovery of the losses caused to the Trusted Gold Key Finance and /or Trusted Gold Key Finance reserve its rights to recall the entire loan, which shall be at our own risk, cost and consequences and I/we shall be liable for the same.<br>
            17. I/we hereby state that, in the event any breach of terms and conditions of the Trusted Gold Key Finance, the Trusted Gold Key Finance have full rights to initiate appropriate legal proceeding both civil and criminal against me/us to recover the entire loan along with interest, late payment charges, default interest and other charges, which shall be at our own risk, cost and consequences and I/we shall be liable for the same.<br>
            18. I/we hereby state that, at any point of time, if Trusted Gold Key Finance shall ask for any additional information and/or documents and/or short fall on valuation of gold ornaments, pertaining to gold ornaments then I/we shall be obliged to submit necessary information/ documents and/or any shortfall amount to Trusted Gold Key Finance within the period of 3 working days of receipt of communication from the Trusted Gold Key Finance.<br>
            19. I/we further state that, if due to any reason, I/ we failed to submit or hand over the said gold ornaments even after remittance of loan amount, then I undertake to submit/furnish other security for the same amount remitted by Trusted Gold Key Finance against the said gold ornament and /or higher value and/or the amount equivalent to the amount remitted by Trusted Gold Key Finance on the date of transfer of gold ornaments to Trusted Gold Key Finance.<br>
            20. I/we shall undertake that if any disputes arisen under this agreement, the said disputes shall be resolve by arbitration under the provision of the Arbitration and Conciliation Act.
            Solemnly affirmed at Mumbai )<br>
            On this <span class="bold">{{ now()->format('d') }}</span> day of <span class="bold">{{ now()->format('M') }}</span>, {{ now()->format('Y') }} )
        </div>
    </div>

    <!-- ANNEXURE SECTION -->
   
    <div class="annexure-section" style="font-family: Arial, sans-serif; font-size: 8pt; padding-top: 0px;">
        <table width="100%">
            <tr>
                <!-- <td width="60%">
                   
                </td> -->
                <td width="40%" class="text-right">
                    <div  class="bold" style="margin-bottom: 5px;">Deponent</div>
                    <div style="line-height: 2;">
                        Name: _________________________________<br>
                        Address: _______________________________<br>
                        _______________________________________<br>
                        _______________________________________
                    </div>
                </td>
            </tr>
        </table>

        <div style="margin-top: 5px;">
            <div class="bold">Witness:</div>
            <div style="margin-top: 0px; line-height: 2;">
                Signature: _______________________________<br>
                Name: __________________________________<br>
                Address: ________________________________<br>
                ________________________________________
            </div>
        </div>

        <div class="text-center bold underline" style="font-size: 11pt; margin-top: 0px; margin-bottom: 8px;">Annexure-I</div>
        <div class="text-center bold underline" style="font-size: 9pt; margin-bottom: 10px;">Details of Gold Ornament to be Taken Over by Trusted Gold Key Finance.</div>

        <table class="items-table" style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
            <thead>
                <tr>
                    <th style="border: 1px solid grey; padding: 4px; font-size: 7pt;">SR NO.</th>
                    <th style="border: 1px solid grey; padding: 4px; font-size: 7pt;">ORNAMENT DETAILS</th>
                    <th style="border: 1px solid grey; padding: 4px; font-size: 7pt;">NO OF ITEMS</th>
                    <th style="border: 1px solid grey; padding: 4px; font-size: 7pt;">GROSS WEIGHT</th>
                    <th style="border: 1px solid grey; padding: 4px; font-size: 7pt;">APPROX STONE DEDUCTION</th>
                    <th style="border: 1px solid grey; padding: 4px; font-size: 7pt;">NET WEIGHT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $index => $item)
                <tr>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid grey; padding: 4px;">{{ strtoupper($item['ornament']) }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ $item['count'] }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ number_format($item['gross_weight'], 2) }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ number_format($item['stone_deduction'] ?? 0, 2) }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ number_format($item['net_weight'], 2) }}</td>
                </tr>
                @endforeach
               
                @php
                    $rowCount = count($items);
                    $blankRows = max(0, 6 - $rowCount);
                @endphp

                @for($i = 0; $i < $blankRows; $i++)
                    <tr>
                        <td style="border: 1px solid grey; padding: 4px; height: 10px;"></td>
                        <td style="border: 1px solid grey; padding: 4px;"></td>
                        <td style="border: 1px solid grey; padding: 4px;"></td>
                        <td style="border: 1px solid grey; padding: 4px;"></td>
                        <td style="border: 1px solid grey; padding: 4px;"></td>
                        <td style="border: 1px solid grey; padding: 4px;"></td>
                    </tr>
                @endfor
                
                <tr class="bold">
                    <td colspan="2" style="border: 1px solid grey; padding: 4px; text-align: center;">TOTAL</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ collect($items)->sum('count') }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ number_format($loan->goldPacket->gross_weight, 2) }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ number_format(collect($items)->sum('stone_deduction'), 2) }}</td>
                    <td style="border: 1px solid grey; padding: 4px; text-align: center;">{{ number_format($loan->goldPacket->net_weight, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <table width="100%" style="border-collapse: collapse; margin-top: 10px;">
            <tr><td style="border: 1px solid grey; padding: 3px; font-weight: bold; width: 40%; font-size: 7pt;" >LOAN NUMBER</td><td style="border: 1px solid grey; padding: 3px; font-size: 7pt;">{{ $loan->loan_no }}</td></tr>
            <tr><td style="border: 1px solid grey; padding: 3px; font-weight: bold; font-size: 7pt;">LOAN AMOUNT</td><td style="border: 1px solid grey; padding: 3px; font-size: 7pt;"><span style="font-family: DejaVu Sans;">&#8377;</span> {{ number_format($loan->loan_amount, 2) }}</td></tr>
            <tr><td style="border: 1px solid grey; padding: 3px; font-weight: bold; font-size: 7pt;">RATE OF INTEREST</td><td style="border: 1px solid grey; padding: 3px; font-size: 7pt;">{{ number_format($loan->interest_rate * 12, 2) }}% (Per Annum)</td></tr>
            <tr><td style="border: 1px solid grey; padding: 3px; font-weight: bold; font-size: 7pt;">CASH</td><td style="border: 1px solid grey; padding: 3px; font-size: 7pt;"><span style="font-family: DejaVu Sans;">&#8377;</span> {{ number_format($loan->payment_cash, 2) }}</td></tr>
            <tr><td style="border: 1px solid grey; padding: 3px; font-weight: bold; font-size: 7pt;">BANK</td><td style="border: 1px solid grey; padding: 3px; font-size: 7pt;"><span style="font-family: DejaVu Sans;">&#8377;</span> {{ number_format($loan->payment_bank, 2) }}</td></tr>
            <tr><td style="border: 1px solid grey; padding: 3px; font-weight: bold; font-size: 7pt;">OTHERS</td><td style="border: 1px solid grey; padding: 3px; font-size: 7pt;"><span style="font-family: DejaVu Sans;">&#8377;</span> {{ number_format($loan->payment_others, 2) }}</td></tr>
        </table>
        <div>
            <div style="margin-top: 5px;">
                <div style="line-height: 3;">
                    <div class="bold">Customer Name:-</div>
                    <div class="bold">Customer Sign:-</div>
                    <div class="bold">Date:-</div>
                </div>
            </div>
        </div>
    </div>
</div>
