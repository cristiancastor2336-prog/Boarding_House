<?php
session_start();
include('admin-php/conn.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all landlords that the admin has conversations with
$admin_id = $_SESSION['admin_id'];

// Get distinct landlords who have exchanged messages with admin
$landlord_query = "SELECT DISTINCT 
    m.landlordid,
    l.firstname,
    l.lastname,
    l.email,
    (SELECT text FROM message 
     WHERE (admin_id = ? AND landlordid = m.landlordid) 
     OR (landlordid = m.landlordid AND admin_id IS NOT NULL)
     ORDER BY send_date DESC LIMIT 1) as last_message,
    (SELECT send_date FROM message 
     WHERE (admin_id = ? AND landlordid = m.landlordid) 
     OR (landlordid = m.landlordid AND admin_id IS NOT NULL)
     ORDER BY send_date DESC LIMIT 1) as last_message_time,
    (SELECT COUNT(*) FROM message 
     WHERE landlordid = m.landlordid 
     AND admin_id IS NULL) as unread_count
FROM message m
LEFT JOIN landlord l ON m.landlordid = l.landlordid
WHERE m.admin_id = ? OR (m.landlordid IS NOT NULL AND m.admin_id IS NOT NULL)
GROUP BY m.landlordid, l.firstname, l.lastname, l.email
ORDER BY last_message_time DESC";

$stmt = $conn->prepare($landlord_query);
$stmt->bind_param("iii", $admin_id, $admin_id, $admin_id);
$stmt->execute();
$landlord_result = $stmt->get_result();
$landlords = $landlord_result->fetch_all(MYSQLI_ASSOC);

// Get selected landlord messages
$selected_landlord_id = isset($_GET['landlord_id']) ? $_GET['landlord_id'] : null;
$messages = [];

if ($selected_landlord_id) {
    // Fetch messages for selected landlord
    $message_query = "SELECT 
        m.message_id,
        m.admin_id,
        m.landlordid,
        m.tenantid,
        m.firstname,
        m.lastname,
        m.text,
        m.send_date
    FROM message m
    WHERE (m.admin_id = ? AND m.landlordid = ?)
       OR (m.landlordid = ? AND m.admin_id IS NOT NULL)
    ORDER BY m.send_date ASC";
    
    $stmt = $conn->prepare($message_query);
    $stmt->bind_param("iii", $admin_id, $selected_landlord_id, $selected_landlord_id);
    $stmt->execute();
    $message_result = $stmt->get_result();
    $messages = $message_result->fetch_all(MYSQLI_ASSOC);
    
    // Mark messages as read (update admin_id for unread messages)
    $update_query = "UPDATE message SET admin_id = ? WHERE landlordid = ? AND admin_id IS NULL";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ii", $admin_id, $selected_landlord_id);
    $stmt->execute();
}

// Get selected landlord info
$selected_landlord = null;
if ($selected_landlord_id) {
    foreach ($landlords as $landlord) {
        if ($landlord['landlordid'] == $selected_landlord_id) {
            $selected_landlord = $landlord;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Messages</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <style>
        /* All your existing CSS styles remain the same */
        body {
            padding: 0;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #070707;
            padding: 15px 40px;
            background-color: #fff;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo p {
            text-decoration: none;
            color: rgb(11, 11, 11);
            padding-top: 20px;
        }

        .sidebar {
            width: 260px;
            background-color: #fff;
            border-right: 1px solid #e0e0e0;
            border-top: 1px solid #e0e0e0;
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            align-items: start;
            position: fixed;
            top: 70px;
            height: calc(100% - 70px);
            overflow-y: auto;
        }

        .menu {
            list-style: none;
            width: 100%;
            padding: 0;
            margin: 0;
            padding-top: 30px;
        }

        .menu li {
            width: 100%;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            text-decoration: none;
            color: #1e1e1e;
            font-weight: 500;
            transition: 0.3s;
            border-radius: 8px;
            margin: 4px 10px;
        }

        .menu a i {
            font-size: 20px;
            transition: color 0.3s;
        }

        .menu a:hover {
            background-color: #007bff;
            color: white;
        }

        .menu a:hover i {
            color: #f1f3f5;
        }

        .menu a.active {
            background-color: #007bff;
            color: white;
        }

        .menu a.active i {
            color: white;
        }

        .content {
            margin-left: 260px;
            padding: 100px 40px 40px;
            flex: 1;
        }

        .content h2 {
            color: #333;
            margin-bottom: 25px;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            text-decoration: none;
            color: #1e1e1e;
            font-weight: 500;
            border-radius: 8px;
            margin: 10px;
            width: calc(100% - 20px);
            background: none;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            text-align: left;
            margin-top: 50px;
        }

        .logout-btn i {
            font-size: 20px;
            transition: color 0.3s;
        }

        .logout-btn a {
            text-decoration: none;
        }

        .logout-btn:hover {
            background-color: #fe0b14;
            color: white;
        }

        .logout-btn:hover i {
            color: #f1f3f5;
        }

        /* Profile */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            border-radius: 25px;
            background: #f8f9fa;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .user-profile:hover {
            background: #f1f2f6;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7022e6ff, #3f12f3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 3px 6px rgba(230, 126, 34, 0.2);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 15px;
            line-height: 1.2;
        }

        .user-role {
            font-size: 12px;
            color: #7f8c8d;
            line-height: 1.2;
        }

        /* Chat Container */
        .chat-container {
            display: flex;
            height: calc(100vh - 200px);
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Users List */
        .users-list {
            width: 300px;
            border-right: 1px solid #e0e0e0;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .user-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .user-item:hover {
            background: #e9ecef;
            text-decoration: none;
            color: inherit;
        }

        .user-item.active {
            background: #007bff;
            color: white;
        }

        .user-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7022e6ff, #3f12f3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 15px;
        }

        .user-info-small {
            flex: 1;
        }

        .user-name-small {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .last-message {
            font-size: 12px;
            color: #6c757d;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 180px;
        }

        .user-item.active .last-message {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Chat Area */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
            background: #fff;
        }

        .chat-header h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 15px;
            max-width: 70%;
        }

        .message.sent {
            margin-left: auto;
        }

        .message-content {
            padding: 12px 15px;
            border-radius: 15px;
            position: relative;
        }

        .message.received .message-content {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-top-left-radius: 5px;
        }

        .message.sent .message-content {
            background: #007bff;
            color: white;
            border-top-right-radius: 5px;
        }

        .message-time {
            font-size: 11px;
            color: #6c757d;
            margin-top: 5px;
            text-align: right;
        }

        .message.sent .message-time {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Message Input Form */
        .message-input-container {
            padding: 20px;
            border-top: 1px solid #e0e0e0;
            background: #fff;
        }

        .message-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .message-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: border 0.3s;
        }

        .message-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        .send-button {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .send-button:hover {
            background: #0056b3;
        }

        .send-button i {
            font-size: 20px;
        }

        /* No Chat Selected */
        .no-chat-selected {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 16px;
        }

        /* Time Styling */
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }

        .sender-name {
            font-weight: 600;
            color: #333;
        }

        .message.received .sender-name {
            color: #007bff;
        }

        /* Attachment Button */
        .attachment-button {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #e0e0e0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .attachment-button:hover {
            background: #e9ecef;
            color: #495057;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .menu a span {
                display: none;
            }

            .content {
                margin-left: 70px;
                padding: 100px 20px 20px;
            }

            .users-list {
                width: 250px;
            }

            .chat-container {
                height: calc(100vh - 150px);
            }
        }

        .unread-badge {
            background: #007bff;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            margin-left: auto;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        .no-messages {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #6c757d;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <p style="font-family: cursive; color: #007bff;">LILY LUXURY</p>
        </div>
        <div class="user-profile">
            <div class="user-avatar">
                <?php echo substr($_SESSION['admin_name'] ?? 'A', 0, 1); ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                <span class="user-role">Admin</span>
            </div>
        </div>
    </header>

    <aside class="sidebar">
        <ul class="menu">
            <li>
                <a href="admin_dashboard.php">
                    <i class="fi fi-tr-house-window"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="admin_message_chat.php" class="active">
                    <i class="fi fi-tr-envelope"></i>
                    <span>Messages</span>
                </a>
            </li>
            <li>
                <a href="accept_property.php">
                    <i class="fi fi-tr-bars-sort"></i>
                    <span>Listing Requests</span>
                </a>
            </li>
            <li>
                <a href="">
                    <i class="fi fi-tr-users-alt"></i>
                    <span>Members</span>
                </a>
            </li>
            <li>
                <a href="admin_review.php">
                    <i class="fi fi-tr-feedback"></i>
                    <span>Review</span>
                </a>
            </li>
        </ul>
        <a style="text-decoration: none; bottom: 0px; position: absolute;" href="../logout.php" class="logout-btn">
            <i class="fi fi-tr-user-logout"></i>
            <span>Logout</span>
        </a>
    </aside>

    <section class="content mt-4">
        <h2>Messages (Landlords)</h2>
        
        <div class="chat-container">
            <!-- Users List -->
            <div class="users-list">
                <?php if (count($landlords) > 0): ?>
                    <?php foreach ($landlords as $landlord): ?>
                        <a href="?landlord_id=<?php echo $landlord['landlordid']; ?>" 
                           class="user-item <?php echo ($selected_landlord_id == $landlord['landlordid']) ? 'active' : ''; ?>">
                            <div class="user-avatar-small">
                                <?php echo substr($landlord['firstname'], 0, 1) . substr($landlord['lastname'], 0, 1); ?>
                            </div>
                            <div class="user-info-small">
                                <div class="user-name-small">
                                    <?php echo htmlspecialchars($landlord['firstname'] . ' ' . $landlord['lastname']); ?>
                                </div>
                                <div class="last-message">
                                    <?php 
                                    $last_message = $landlord['last_message'] ?? 'No messages yet';
                                    echo strlen($last_message) > 30 ? substr($last_message, 0, 30) . '...' : $last_message;
                                    ?>
                                </div>
                            </div>
                            <?php if ($landlord['unread_count'] > 0 && $selected_landlord_id != $landlord['landlordid']): ?>
                                <div class="unread-badge"><?php echo $landlord['unread_count']; ?></div>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fi fi-tr-envelope"></i>
                        <p>No conversations with landlords yet</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Chat Area -->
            <div class="chat-area">
                <?php if ($selected_landlord): ?>
                    <!-- Chat Header -->
                    <div class="chat-header">
                        <h3><?php echo htmlspecialchars($selected_landlord['firstname'] . ' ' . $selected_landlord['lastname']); ?></h3>
                        <small class="text-muted"><?php echo htmlspecialchars($selected_landlord['email']); ?></small>
                    </div>

                    <!-- Chat Messages -->
                    <div class="chat-messages" id="chatMessages">
                        <?php if (count($messages) > 0): ?>
                            <?php foreach ($messages as $message): ?>
                                <?php 
                                $is_sent = $message['admin_id'] == $admin_id;
                                $sender_name = $is_sent ? 'You' : htmlspecialchars($message['firstname'] . ' ' . $message['lastname']);
                                $time = date('h:i A', strtotime($message['send_date']));
                                ?>
                                <div class="message <?php echo $is_sent ? 'sent' : 'received'; ?>">
                                    <?php if (!$is_sent): ?>
                                        <div class="message-header">
                                            <span class="sender-name"><?php echo $sender_name; ?></span>
                                            <span class="message-time"><?php echo $time; ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="message-content">
                                        <?php echo htmlspecialchars($message['text']); ?>
                                    </div>
                                    <?php if ($is_sent): ?>
                                        <div class="message-time"><?php echo $time; ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-messages">
                                <p>No messages yet. Start the conversation!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Message Input Form -->
                    <div class="message-input-container">
                        <form class="message-form" id="messageForm" method="POST" action="send_message.php">
                            <input type="hidden" name="landlord_id" value="<?php echo $selected_landlord_id; ?>">
                            <input type="hidden" name="admin_id" value="<?php echo $admin_id; ?>">
                            <button type="button" class="attachment-button" title="Attach file">
                                <i class="fi fi-tr-paperclip"></i>
                            </button>
                            <input type="text" class="message-input" name="message" placeholder="Type your message here..." required>
                            <button type="submit" class="send-button" title="Send message">
                                <i class="fi fi-tr-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- No Chat Selected -->
                    <div class="no-chat-selected">
                        <div class="empty-state">
                            <i class="fi fi-tr-comment-alt"></i>
                            <h4>Select a conversation</h4>
                            <p>Choose a landlord from the list to start chatting</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    
    <script>
        // Auto-scroll to bottom of chat
        window.addEventListener('load', function() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });

        // Handle message form submission with AJAX
        document.getElementById('messageForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const messageInput = form.querySelector('.message-input');
            const message = messageInput.value.trim();
            
            if (message) {
                // Create FormData object
                const formData = new FormData(form);
                
                // Send AJAX request
                fetch('send_message.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Add message to chat
                        const chatMessages = document.getElementById('chatMessages');
                        const now = new Date();
                        const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        
                        const messageDiv = document.createElement('div');
                        messageDiv.className = 'message sent';
                        messageDiv.innerHTML = `
                            <div class="message-content">${message}</div>
                            <div class="message-time">${timeString}</div>
                        `;
                        
                        chatMessages.appendChild(messageDiv);
                        messageInput.value = '';
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                        
                        // Reload page after 1 second to show any reply
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        alert('Failed to send message: ' + data.error);
                    }
                })
                
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while sending the message');
                });
            }
        });

        // Allow Enter to submit (but Shift+Enter for new line)
        document.querySelector('.message-input')?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('messageForm').dispatchEvent(new Event('submit'));
            }
        });
        
    </script>
</body>

</html>