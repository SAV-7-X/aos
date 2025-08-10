
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <link href="https://fonts.googleapis.com/css2?family=Gidole:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Gidole', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .email-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .email-header p {
            font-size: 16px;
            opacity: 0.9;
            font-weight: 400;
        }
        
        .email-body {
            padding: 40px 30px;
        }
        
        .contact-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 20px;
            align-items: flex-start;
        }
        
        .info-row:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: 700;
            color: #495057;
            min-width: 80px;
            margin-right: 15px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            color: #333;
            font-size: 16px;
            flex: 1;
            word-break: break-word;
        }
        
        .message-section {
            background-color: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 25px;
        }
        
        .message-section h3 {
            color: #495057;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 8px;
        }
        
        .message-content {
            color: #333;
            font-size: 16px;
            line-height: 1.7;
            white-space: pre-wrap;
        }
        
        .email-footer {
            background-color: #343a40;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .email-footer p {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 10px;
        }
        
        .timestamp {
            font-size: 12px;
            opacity: 0.6;
            font-style: italic;
        }
        
        .divider {
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            margin: 30px 0;
            border-radius: 1px;
        }
        
        @media (max-width: 480px) {
            .email-container {
                margin: 0;
                border-radius: 0;
            }
            
            .email-header {
                padding: 30px 20px;
            }
            
            .email-header h1 {
                font-size: 24px;
            }
            
            .email-body {
                padding: 30px 20px;
            }
            
            .contact-info {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
                margin-bottom: 15px;
            }
            
            .info-label {
                margin-bottom: 5px;
                margin-right: 0;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header Section -->
        <div class="email-header">
            <h1>Contact Form Submission</h1>
            <p>New message received from your website</p>
        </div>
        
        <!-- Body Section -->
        <div class="email-body">
            <!-- Contact Information -->
            <div class="contact-info">
                <div class="info-row">
                    <div class="info-label">Name:</div>
                    <div class="info-value">{{ $name }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value">{{ $email }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Subject:</div>
                    <div class="info-value">{{ $subject }}</div>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="divider"></div>
            
            <!-- Message Section -->
            <div class="message-section">
                <h3>Message Details</h3>
                <div class="message-content">{{ $contact_message }}</div>
            </div>
        </div>
        
        <!-- Footer Section -->
        <div class="email-footer">
            <p>This email was sent from your website's contact form.</p>
            <p>Please reply directly to the sender's email address above.</p>
            <div class="timestamp">
                Received on {{ date('F j, Y \a\t g:i A') }}
            </div>
        </div>
    </div>
</body>
</html>