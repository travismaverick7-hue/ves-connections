<div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; color: #1e293b;">
    <div style="background-color: #10b981; padding: 20px; color: white; text-align: center;">
        <h2 style="margin: 0;">VES Connections Inquiry</h2>
    </div>

    <div style="padding: 30px;">
        <p style="font-size: 16px;">Hello Team, you have received a new message:</p>

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9; font-weight: bold; width: 100px;">Name:</td>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9;">{{ $formData['name'] }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9; font-weight: bold;">Phone:</td>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9;">{{ $formData['phone'] }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9; font-weight: bold;">Email:</td>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9;">{{ $formData['email'] ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9; font-weight: bold;">Service:</td>
                <td style="padding: 10px; border-bottom: 1px solid #f1f5f9;">{{ ucfirst(str_replace('_', ' ', $formData['service'])) }}</td>
            </tr>
        </table>

        <div style="margin-top: 30px;">
            <p style="font-weight: bold; margin-bottom: 8px;">Customer Message:</p>
            <div style="background-color: #f8fafc; padding: 15px; border-radius: 8px; border-left: 4px solid #10b981; font-style: italic;">
                "{{ $formData['message'] }}"
            </div>
        </div>
    </div>

    <div style="background-color: #f1f5f9; padding: 15px; text-align: center; font-size: 12px; color: #64748b;">
        This email was sent from the VES Connections Contact Form.
    </div>
</div>
