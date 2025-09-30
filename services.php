<?php
session_start();
$userid =  $_SESSION['user_id'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VisionMate - Interactive Services</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #005b96;
      /* Dark blue for header and buttons */
      --primary-hover: rgba(0, 91, 150, 0.9);
      --secondary: #e0f7fa;
      /* Light blue background */
      --accent: #ffeb3b;
      /* Yellow for registration buttons */
      --accent-hover: rgba(255, 235, 59, 0.9);
      --teal: #207f89;
      /* Teal/greenish-blue for service titles */
      --white: #ffffff;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-300: #d1d5db;
      --gray-400: #9ca3af;
      --gray-500: #6b7280;
      --gray-600: #4b5563;
      --gray-700: #374151;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      min-height: 100vh;
      background-color: var(--secondary);
      /* Light blue background #e0f7fa */
      color: var(--gray-700);
    }

    header {
      background-color: var(--primary);
      /* Dark blue header #005b96 */
      padding: 1rem;
      position: sticky;
      top: 0;
      z-index: 10;
      color: var(--white);
      /* White text in header */
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .header-content {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--white);
      /* White text for logo */
      text-align: center;
      width: 100%;
    }

    .nav-menu {
      display: flex;
      justify-content: center;
      width: 100%;
      margin-top: 1rem;
    }

    .nav-list {
      display: flex;
      list-style: none;
      flex-wrap: wrap;
      justify-content: center;
    }

    .nav-item {
      margin: 0 0.8rem;
    }

    .nav-link {
      color: var(--white);
      text-decoration: none;
      font-size: 1rem;
    }

    .buy-now-btn {
      background-color: var(--accent);
      /* Yellow button #ffeb3b */
      color: var(--primary);
      /* Dark blue text on yellow button */
      padding: 0.5rem 1rem;
      border-radius: 0.25rem;
      font-weight: 600;
      text-decoration: none;
      border: none;
      cursor: pointer;
    }

    .container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    .page-title {
      text-align: center;
      margin-bottom: 1.5rem;
      color: var(--primary);
      font-size: 2rem;
      font-weight: 700;
    }

    .filter-tabs {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      margin-bottom: 2rem;
      gap: 0.5rem;
    }

    .filter-tab {
      padding: 0.75rem 1.25rem;
      background-color: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: 0.25rem;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.2s;
    }

    .filter-tab.active {
      background-color: var(--primary);
      color: var(--white);
      border-color: var(--primary);
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(1, 1fr);
      gap: 2rem;
    }

    @media (min-width: 768px) {
      .services-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (min-width: 1024px) {
      .services-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    .service-card {
      background-color: var(--white);
      border-radius: 0.75rem;
      overflow: hidden;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .service-header {
      padding: 1.5rem;
      text-align: center;
      border-bottom: 1px solid var(--gray-200);
    }

    .service-title {
      color: var(--teal);
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .service-content {
      padding: 1.5rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    /* Form elements common styles */
    .form-group {
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--gray-700);
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      font-size: 0.95rem;
    }

    .button-group {
      display: flex;
      gap: 0.75rem;
      margin-top: auto;
      padding-top: 1rem;
    }

    .btn {
      padding: 0.75rem 1rem;
      border-radius: 0.375rem;
      font-weight: 500;
      cursor: pointer;
      border: none;
      flex: 1;
      text-align: center;
      font-size: 0.95rem;
      transition: background-color 0.2s;
    }

    .btn-primary {
      background-color: var(--primary);
      color: var(--white);
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
    }

    .btn-accent {
      background-color: var(--accent);
      color: var(--primary);
    }

    .btn-accent:hover {
      background-color: var(--accent-hover);
    }

    /* Specific service components */

    /* Virtual Try-On Components */
    .user-type-selector {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .user-type {
      flex: 1;
      padding: 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
    }

    .user-type.active {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.1);
      color: var(--primary);
      font-weight: 500;
    }

    .camera-preview {
      width: 100%;
      height: 200px;
      background-color: var(--gray-100);
      border-radius: 0.5rem;
      margin-bottom: 1.5rem;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--gray-500);
      border: 2px dashed var(--gray-300);
      position: relative;
      overflow: hidden;
    }

    .camera-preview video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: none;
    }

    .camera-controls {
      position: absolute;
      bottom: 0.5rem;
      left: 0;
      right: 0;
      display: flex;
      justify-content: center;
      gap: 0.5rem;
    }

    .camera-btn {
      padding: 0.5rem;
      background-color: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      width: 2.5rem;
      height: 2.5rem;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
    }

    .camera-btn.large {
      width: 3rem;
      height: 3rem;
    }

    .glasses-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }

    .glasses-item {
      border: 1px solid var(--gray-200);
      border-radius: 0.25rem;
      padding: 0.5rem;
      text-align: center;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
    }

    .glasses-item:hover {
      border-color: var(--primary);
    }

    .glasses-item.active {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.1);
    }

    .glasses-image {
      width: 100%;
      height: 60px;
      background-color: var(--gray-100);
      margin-bottom: 0.5rem;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--gray-500);
      font-size: 0.75rem;
    }

    /* Consultation Components */
    .specialty-selector {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .specialty-option {
      padding: 0.5rem 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.2s;
    }

    .specialty-option.active {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.1);
      color: var(--primary);
      font-weight: 500;
    }

    .doctor-list {
      margin-bottom: 1.5rem;
      max-height: 200px;
      overflow-y: auto;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
    }

    .doctor-item {
      padding: 0.75rem;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .doctor-item:hover {
      background-color: var(--gray-100);
    }

    .doctor-item.active {
      background-color: rgba(0, 91, 150, 0.1);
    }

    .doctor-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: var(--gray-200);
      margin-right: 0.75rem;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--gray-500);
      font-size: 0.75rem;
    }

    .doctor-info {
      flex: 1;
    }

    .doctor-name {
      font-weight: 500;
      color: var(--gray-700);
    }

    .doctor-specialty {
      font-size: 0.85rem;
      color: var(--gray-500);
    }

    .rating {
      color: gold;
      font-size: 0.85rem;
    }

    .communication-type {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .comm-option {
      flex: 1;
      padding: 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
    }

    .comm-option.active {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.1);
      color: var(--primary);
      font-weight: 500;
    }

    .faq-list {
      margin-bottom: 1.5rem;
    }

    .faq-item {
      border-bottom: 1px solid var(--gray-200);
    }

    .faq-question {
      padding: 1rem 0;
      font-weight: 500;
      color: var(--primary);
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq-question::after {
      content: "+";
      font-size: 1.25rem;
      color: var(--primary);
    }

    .faq-item.active .faq-question::after {
      content: "-";
    }

    .faq-answer {
      padding: 0 0 1rem 1rem;
      font-size: 0.95rem;
      color: var(--gray-600);
      display: none;
    }

    .faq-item.active .faq-answer {
      display: block;
    }

    /* Medication Components */
    .search-box {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .search-icon {
      position: absolute;
      left: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-400);
    }

    .search-input {
      padding-left: 2.5rem;
    }

    .search-suggestions {
      border: 1px solid var(--gray-300);
      border-top: none;
      border-radius: 0 0 0.375rem 0.375rem;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background-color: var(--white);
      z-index: 5;
      max-height: 200px;
      overflow-y: auto;
      display: none;
    }

    .search-suggestion {
      padding: 0.75rem;
      cursor: pointer;
      border-bottom: 1px solid var(--gray-200);
    }

    .search-suggestion:hover {
      background-color: var(--gray-100);
    }

    .location-input {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .location-input input {
      flex: 1;
    }

    .location-input button {
      padding: 0 1rem;
      background-color: var(--primary);
      color: var(--white);
      border: none;
      border-radius: 0.375rem;
      cursor: pointer;
    }

    .medication-list {
      margin-bottom: 1.5rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      max-height: 150px;
      overflow-y: auto;
    }

    .medication-item {
      padding: 0.75rem;
      border-bottom: 1px solid var(--gray-200);
      cursor: pointer;
    }

    .medication-item:hover {
      background-color: var(--gray-100);
    }

    .medication-name {
      font-weight: 500;
      color: var(--gray-700);
    }

    .medication-details {
      font-size: 0.85rem;
      color: var(--gray-500);
    }

    .upload-area {
      border: 2px dashed var(--gray-300);
      border-radius: 0.375rem;
      padding: 1.5rem;
      text-align: center;
      cursor: pointer;
      margin-bottom: 1.5rem;
      transition: all 0.2s;
    }

    .upload-area:hover,
    .upload-area.dragover {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.05);
    }

    .upload-icon {
      color: var(--gray-400);
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }

    .upload-text {
      color: var(--gray-500);
      font-size: 0.9rem;
    }

    .uploaded-file {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem;
      background-color: var(--gray-100);
      border-radius: 0.25rem;
      margin-top: 0.5rem;
      font-size: 0.9rem;
    }

    .file-delete {
      color: var(--gray-500);
      cursor: pointer;
    }

    .reminders-toggle {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
      cursor: pointer;
    }

    .toggle-switch {
      position: relative;
      width: 3rem;
      height: 1.5rem;
      border-radius: 1.5rem;
      background-color: var(--gray-300);
      margin-right: 0.75rem;
      transition: background-color 0.2s;
    }

    .toggle-slider {
      position: absolute;
      top: 0.125rem;
      left: 0.125rem;
      width: 1.25rem;
      height: 1.25rem;
      border-radius: 50%;
      background-color: var(--white);
      transition: left 0.2s;
    }

    .toggle-switch.active {
      background-color: var(--primary);
    }

    .toggle-switch.active .toggle-slider {
      left: calc(100% - 1.375rem);
    }

    /* Self-Examination Components */
    .test-container {
      margin-bottom: 1.5rem;
    }

    .test-step {
      display: none;
    }

    .test-step.active {
      display: block;
    }

    .test-progress {
      height: 0.5rem;
      background-color: var(--gray-200);
      border-radius: 0.25rem;
      margin-bottom: 1.5rem;
      overflow: hidden;
    }

    .progress-bar {
      height: 100%;
      background-color: var(--primary);
      width: 0%;
      transition: width 0.3s;
    }

    .test-question {
      font-weight: 500;
      font-size: 1.1rem;
      margin-bottom: 1rem;
      color: var(--gray-700);
    }

    .test-options {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }

    .test-option {
      padding: 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
    }

    .test-option:hover {
      border-color: var(--primary);
    }

    .test-option.selected {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.1);
    }

    .step-buttons {
      display: flex;
      justify-content: space-between;
    }

    .test-results {
      display: none;
      text-align: center;
    }

    .result-chart {
      height: 150px;
      background-color: var(--gray-100);
      border-radius: 0.375rem;
      margin-bottom: 1.5rem;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--gray-500);
    }

    .result-message {
      padding: 1rem;
      border-radius: 0.375rem;
      font-weight: 500;
      margin-bottom: 1rem;
    }

    .result-normal {
      background-color: rgba(0, 200, 83, 0.1);
      color: #00a344;
    }

    .result-warning {
      background-color: rgba(255, 193, 7, 0.1);
      color: #d68000;
    }

    .result-danger {
      background-color: rgba(244, 67, 54, 0.1);
      color: #d32f2f;
    }

    .health-tips {
      padding: 1rem;
      background-color: var(--gray-100);
      border-radius: 0.375rem;
      margin-bottom: 1.5rem;
    }

    .tip-title {
      font-weight: 500;
      margin-bottom: 0.5rem;
      color: var(--primary);
    }

    .tip-list {
      list-style-position: inside;
      font-size: 0.9rem;
      color: var(--gray-600);
    }

    .tip-list li {
      margin-bottom: 0.25rem;
    }

    /* Appointments Components */
    .calendar {
      margin-bottom: 1.5rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
    }

    .calendar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem;
      border-bottom: 1px solid var(--gray-200);
    }

    .calendar-nav {
      cursor: pointer;
      padding: 0.25rem 0.5rem;
      border-radius: 0.25rem;
    }

    .calendar-nav:hover {
      background-color: var(--gray-100);
    }

    .calendar-title {
      font-weight: 500;
    }

    .calendar-body {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 2px;
      padding: 0.5rem;
    }

    .weekday {
      text-align: center;
      font-weight: 500;
      font-size: 0.85rem;
      color: var(--gray-500);
      padding: 0.5rem 0;
    }

    .calendar-day {
      height: 2.5rem;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 0.85rem;
      cursor: pointer;
      border-radius: 50%;
      transition: all 0.2s;
    }

    .calendar-day:hover {
      background-color: var(--gray-100);
    }

    .calendar-day.active {
      background-color: var(--primary);
      color: var(--white);
    }

    .calendar-day.available {
      position: relative;
    }

    .calendar-day.available::after {
      content: "";
      position: absolute;
      bottom: 0.25rem;
      width: 0.25rem;
      height: 0.25rem;
      border-radius: 50%;
      background-color: var(--primary);
    }

    .calendar-day.other-month {
      color: var(--gray-400);
    }

    .appointment-form {
      margin-bottom: 1.5rem;
      display: none;
    }

    .appointment-form.active {
      display: block;
    }

    .time-slots {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .time-slot {
      padding: 0.5rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.25rem;
      text-align: center;
      font-size: 0.85rem;
      cursor: pointer;
    }

    .time-slot.active {
      border-color: var(--primary);
      background-color: rgba(0, 91, 150, 0.1);
      color: var(--primary);
    }

    .time-slot.unavailable {
      background-color: var(--gray-100);
      color: var(--gray-400);
      cursor: not-allowed;
    }

    .appointment-list {
      margin-bottom: 1.5rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.375rem;
      max-height: 200px;
      overflow-y: auto;
      display: none;
    }

    .appointment-list.active {
      display: block;
    }

    .appointment-item {
      padding: 0.75rem;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .appointment-date {
      font-weight: 500;
      color: var(--primary);
    }

    .appointment-details {
      font-size: 0.85rem;
      color: var(--gray-600);
    }

    .appointment-actions {
      display: flex;
      gap: 0.5rem;
    }

    .appointment-action {
      color: var(--gray-500);
      cursor: pointer;
      transition: color 0.2s;
    }

    .appointment-action:hover {
      color: var(--primary);
    }

    /* Learn More Components */
    .topics-filter {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .topic-filter {
      padding: 0.5rem 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.25rem;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
    }

    .topic-filter.active {
      background-color: var(--primary);
      color: var(--white);
      border-color: var(--primary);
    }

    .content-tabs {
      display: flex;
      border-bottom: 1px solid var(--gray-300);
      margin-bottom: 1rem;
    }

    .content-tab {
      padding: 0.75rem 1.25rem;
      font-weight: 500;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      transition: all 0.2s;
    }

    .content-tab.active {
      color: var(--primary);
      border-bottom-color: var(--primary);
    }

    .content-panel {
      display: none;
    }

    .content-panel.active {
      display: block;
    }

    .article-list {
      margin-bottom: 1.5rem;
    }

    .article-item {
      padding: 0.75rem;
      border-bottom: 1px solid var(--gray-200);
      cursor: pointer;
    }

    .article-title {
      font-weight: 500;
      color: var(--teal);
      margin-bottom: 0.25rem;
    }

    .article-preview {
      font-size: 0.85rem;
      color: var(--gray-600);
      margin-bottom: 0.5rem;
    }

    .article-meta {
      font-size: 0.75rem;
      color: var(--gray-500);
    }

    .article-content {
      display: none;
      padding: 1rem;
      background-color: var(--gray-100);
      border-radius: 0.375rem;
      margin-top: 0.5rem;
    }

    .article-back {
      color: var(--primary);
      font-weight: 500;
      cursor: pointer;
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
      display: inline-block;
    }

    .video-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .video-item {
      cursor: pointer;
    }

    .video-thumbnail {
      position: relative;
      height: 100px;
      background-color: var(--gray-100);
      border-radius: 0.375rem;
      margin-bottom: 0.5rem;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--gray-500);
    }

    .play-icon {
      position: absolute;
      font-size: 2rem;
      color: var(--white);
      background-color: rgba(0, 0, 0, 0.5);
      width: 3rem;
      height: 3rem;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .video-title {
      font-weight: 500;
      font-size: 0.9rem;
      color: var(--gray-700);
    }

    .video-info {
      font-size: 0.75rem;
      color: var(--gray-500);
    }

    .video-player {
      display: none;
      margin-bottom: 1.5rem;
    }

    .video-frame {
      width: 100%;
      height: 200px;
      background-color: var(--gray-800);
      border-radius: 0.375rem;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--gray-300);
      margin-bottom: 0.5rem;
    }

    .video-close {
      color: var(--primary);
      font-weight: 500;
      cursor: pointer;
    }

    .search-faq {
      margin-bottom: 1rem;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="header-content">
      <div class="logo">VisionMate</div>
    </div>
    <div class="nav-menu">
      <ul class="nav-list">
        <li class="nav-item"><a href="patient-profile.php" class="nav-link">Profile</a></li>
        <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
        <li  class="nav-item"><a href="db_pages/logout.php" class="nav-link">Logout</a></li>
      </ul>
    </div>
  </header>

  <div class="container">
    <h1 class="page-title">Our Services</h1>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <div class="filter-tab active" data-filter="all">All Services</div>
      <div class="filter-tab" data-filter="health">Eye Health</div>
      <div class="filter-tab" data-filter="appointments">Appointments</div>
      <div class="filter-tab" data-filter="products">Products</div>
    </div>

    <!-- Services Grid -->
    <div class="services-grid">
      <!-- Virtual Try-On Service -->
      <div class="service-card" data-category="products">
        <div class="service-header">
          <h2 class="service-title">Virtual Try-On</h2>
          <p>Experience trying on glasses virtually</p>
        </div>
        <div class="service-content">
          <!-- User Type Selection -->
          <div class="form-group">
            <label>I'm shopping for</label>
            <div class="user-type-selector">
              <div class="user-type active" data-type="men">Men's</div>
              <div class="user-type" data-type="women">Women's</div>
              <div class="user-type" data-type="kids">Children's</div>
            </div>
          </div>

          <!-- Camera Preview -->
          <div class="camera-preview">
            <div id="camera-placeholder">Enable camera to try on glasses</div>
            <video id="camera-feed" autoplay playsinline></video>
            <div class="camera-controls">
              <div class="camera-btn" id="camera-toggle">??</div>
              <div class="camera-btn large" id="capture-photo">??</div>
              <div class="camera-btn" id="switch-camera">??</div>
            </div>
          </div>

          <!-- Glasses Gallery -->
          <div class="form-group">
            <label>Select Glasses Style</label>
            <div class="glasses-grid" id="men-glasses">
              <div class="glasses-item" data-glasses="round">
                <div class="glasses-image">Round Frame</div>
                <div>Classic Round</div>
              </div>
              <div class="glasses-item" data-glasses="square">
                <div class="glasses-image">Square Frame</div>
                <div>Modern Square</div>
              </div>
              <div class="glasses-item" data-glasses="aviator">
                <div class="glasses-image">Aviator</div>
                <div>Pilot Style</div>
              </div>
              <div class="glasses-item" data-glasses="rectangular">
                <div class="glasses-image">Rectangular</div>
                <div>Business Style</div>
              </div>
            </div>

            <div class="glasses-grid" id="women-glasses" style="display: none;">
              <div class="glasses-item" data-glasses="cat-eye">
                <div class="glasses-image">Cat Eye</div>
                <div>Elegant Cat Eye</div>
              </div>
              <div class="glasses-item" data-glasses="round-women">
                <div class="glasses-image">Round Frame</div>
                <div>Feminine Round</div>
              </div>
              <div class="glasses-item" data-glasses="oversized">
                <div class="glasses-image">Oversized</div>
                <div>Fashion Statement</div>
              </div>
              <div class="glasses-item" data-glasses="rectangle-women">
                <div class="glasses-image">Rectangle</div>
                <div>Professional Look</div>
              </div>
            </div>

            <div class="glasses-grid" id="kids-glasses" style="display: none;">
              <div class="glasses-item" data-glasses="fun-round">
                <div class="glasses-image">Fun Round</div>
                <div>Colorful Round</div>
              </div>
              <div class="glasses-item" data-glasses="sport">
                <div class="glasses-image">Sport Style</div>
                <div>Active Kids</div>
              </div>
              <div class="glasses-item" data-glasses="character">
                <div class="glasses-image">Character</div>
                <div>Cartoon Heroes</div>
              </div>
              <div class="glasses-item" data-glasses="classic-kids">
                <div class="glasses-image">Classic</div>
                <div>Simple Design</div>
              </div>
            </div>
          </div>

          <div class="button-group">
            <button class="btn btn-accent" id="save-image">Save Image</button>
            <button class="btn btn-primary" id="add-favorite">Add to Favorites</button>
          </div>
        </div>
      </div>

      <!-- Consultation Service -->
      <div class="service-card" data-category="health,appointments">
        <div class="service-header">
          <h2 class="service-title">Consultation</h2>
          <p>Schedule an appointment with an expert</p>
        </div>
        <div class="service-content">
          <!-- Specialty Selection -->
          <div class="form-group">
            <label>Select Specialty</label>
            <div class="specialty-selector">
              <div class="specialty-option active" data-specialty="general">General Eye Care</div>
              <div class="specialty-option" data-specialty="glaucoma">Orthoptist</div>
              <div class="specialty-option" data-specialty="cataract">Cataract</div>
              <div class="specialty-option" data-specialty="pediatric">Pediatric</div>
            </div>
          </div>

          <!-- Doctor Selection -->
          <div class="form-group">
            <label>Available Doctors</label>
            <div class="doctor-list" id="doctor-list-general">
                             <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM doctors";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                      echo '<div class="doctor-item" data-doctor="'.$row["full_name"].'" data-id-doctor="'.$row["id"].'" >';
                                      echo '  <div class="doctor-avatar">DR</div>';
                                      echo '  <div class="doctor-info">';
                                      echo '    <div class="doctor-name">Dr. '.$row["full_name"].'</div>';
                                      echo '    <div class="doctor-specialty">'.$row["specialty"].'</div>';
                                      echo '  </div>';
                                      echo '  <div class="rating"></div>';
                                      echo '</div>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No doctor found.</td></tr>";
                                }

                                $conn->close();  
                              ?>      

              </div>

            <div class="doctor-list" id="doctor-list-glaucoma" style="display: none;">

                              <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM doctors WHERE specialty IN ('optometrist', 'ophthalmologist');";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                      echo '<div class="doctor-item" data-doctor="'.$row["full_name"].'" data-id-doctor="'.$row["id"].'" >';
                                      echo '  <div class="doctor-avatar">DR</div>';
                                      echo '  <div class="doctor-info">';
                                      echo '    <div class="doctor-name">Dr. '.$row["full_name"].'</div>';
                                      echo '    <div class="doctor-specialty">'.$row["specialty"].'</div>';
                                      echo '  </div>';
                                      echo '  <div class="rating"></div>';
                                      echo '</div>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No doctor found.</td></tr>";
                                }

                                $conn->close();  
                              ?>  
            </div>

            <div class="doctor-list" id="doctor-list-cataract" style="display: none;">
                             <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM doctors WHERE specialty IN ('Ocularist', 'Optician');";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                      echo '<div class="doctor-item" data-doctor="'.$row["full_name"].'" data-id-doctor="'.$row["id"].'" >';
                                      echo '  <div class="doctor-avatar">DR</div>';
                                      echo '  <div class="doctor-info">';
                                      echo '    <div class="doctor-name">Dr. '.$row["full_name"].'</div>';
                                      echo '    <div class="doctor-specialty">'.$row["specialty"].'</div>';
                                      echo '  </div>';
                                      echo '  <div class="rating"></div>';
                                      echo '</div>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No doctor found.</td></tr>";
                                }

                                $conn->close();  
                              ?>  
            </div>

            <div class="doctor-list" id="doctor-list-pediatric" style="display: none;">
                              <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM doctors WHERE specialty = 'Orthoptist';";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                      echo '<div class="doctor-item" data-doctor="'.$row["full_name"].'" data-id-doctor="'.$row["id"].'" >';
                                      echo '  <div class="doctor-avatar">DR</div>';
                                      echo '  <div class="doctor-info">';
                                      echo '    <div class="doctor-name">Dr. '.$row["full_name"].'</div>';
                                      echo '    <div class="doctor-specialty">'.$row["specialty"].'</div>';
                                      echo '  </div>';
                                      echo '  <div class="rating"></div>';
                                      echo '</div>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No doctor found.</td></tr>";
                                }

                                $conn->close();  
                              ?> 
            </div>

          </div>

          <!-- Communication Type -->
          <div class="form-group">
            <label>Preferred Communication</label>
            <div class="communication-type">
              <div class="comm-option active" data-comm="video">Video Call</div>
              <div class="comm-option" data-comm="chat">Live Chat</div>
            </div>
          </div>

          <!-- Basic Form -->
          <input type="hidden" name="user_id" id="user_id">
          <input type="hidden" name="user_type" id="user_type">

          <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="patient_name" id="user-name" placeholder="Enter your name">
          </div>
          <div class="form-group">
            <label>Your Phone</label>
            <input type="text" name="patient_phone" id="user-phone"
              placeholder="Enter your phone that will use for Consultation">
          </div>


          <!-- FAQ Section -->
          <div class="form-group">
            <label>Common Questions</label>
            <div class="faq-list">
              <div class="faq-item">
                <div class="faq-question">What should I prepare for my appointment?</div>
                <div class="faq-answer">Please bring your current glasses or contacts, a list of medications, and any
                  previous eye exam records if available.</div>
              </div>
              <div class="faq-item">
                <div class="faq-question">How long does a consultation take?</div>
                <div class="faq-answer">A standard consultation takes approximately 30-45 minutes, depending on the
                  complexity of your case.</div>
              </div>
              <div class="faq-item">
                <div class="faq-question">Is my insurance accepted?</div>
                <div class="faq-answer">We accept most major insurance plans. You can verify your coverage by contacting
                  our office before your appointment.</div>
              </div>
            </div>
          </div>

          <div class="button-group">
            <button class="btn btn-primary" id="book-consultation">Book Appointment</button>
            <!-- <button class="btn btn-accent" id="start-chat">Start Chat Now</button> -->
          </div>
        </div>
      </div>

      <!-- Medication Service -->
      <div class="service-card" data-category="health,products">
        <div class="service-header">
          <h2 class="service-title">Medication</h2>
          <p>Access your medications and check availability</p>
        </div>
        <div class="service-content">
          <!-- Search Bar with Suggestions -->
          <div class="form-group">
            <label>Find Medication</label>
            <div class="search-box">
              <div class="search-icon">??</div>
              <input type="text" class="search-input" id="medication-search"
                placeholder="Search for eye medications...">
              <div class="search-suggestions" id="med-suggestions">
                <div class="search-suggestion" data-med="latanoprost">Latanoprost (Glaucoma)</div>
                <div class="search-suggestion" data-med="artificial-tears">Artificial Tears (Dry Eyes)</div>
                <div class="search-suggestion" data-med="allergy-drops">Allergy Eye Drops</div>
                <div class="search-suggestion" data-med="antibiotic">Antibiotic Eye Drops</div>
              </div>
            </div>
          </div>

          <!-- Location Lookup -->
          <div class="form-group">
            <label>Check Availability Near You</label>
            <div class="location-input">
              <input type="text" placeholder="Enter ZIP code" id="zip-code">
              <button id="check-location">Check</button>
            </div>
          </div>

          <!-- Medication List -->
          <div class="form-group">
            <label>Available Medications</label>
            <div class="medication-list">
              <div class="medication-item" data-med="latanoprost">
                <div class="medication-name">Latanoprost</div>
                <div class="medication-details">For glaucoma - Available at 3 pharmacies nearby</div>
              </div>
              <div class="medication-item" data-med="artificial-tears">
                <div class="medication-name">Artificial Tears</div>
                <div class="medication-details">For dry eyes - Available at 5 pharmacies nearby</div>
              </div>
              <div class="medication-item" data-med="allergy-drops">
                <div class="medication-name">Allergy Eye Drops</div>
                <div class="medication-details">For allergies - Available at 4 pharmacies nearby</div>
              </div>
            </div>
          </div>

          <!-- Upload Prescription -->
          <div class="form-group">
            <label>Upload Prescription</label>
            <div class="upload-area" id="prescription-upload">
              <div class="upload-icon">??</div>
              <div class="upload-text">Click to upload or drag and drop</div>
              <input type="file" id="prescription-file" style="display: none;" accept="image/*,application/pdf">
            </div>
            <div id="uploaded-file-info"></div>
          </div>

          <!-- Reminder Toggle -->
          <div class="form-group">
            <div class="reminders-toggle">
              <div class="toggle-switch" id="reminder-toggle">
                <div class="toggle-slider"></div>
              </div>
              <span>Enable medication reminders</span>
            </div>
          </div>

          <div class="button-group">
            <button class="btn btn-primary" id="check-availability">Check Availability</button>
            <button class="btn btn-accent" id="set-reminders">Set Reminders</button>
          </div>
        </div>
      </div>

      <!-- Self-Examination Service -->
      <div class="service-card" data-category="health">
        <div class="service-header">
          <h2 class="service-title">Self-Examination</h2>
          <p>Frequently check your eye health</p>
        </div>
        <div class="service-content">
          <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="" id="eyes-user-name" placeholder="Enter your name">
          </div>
          <div class="form-group">
            <label>Your Phone</label>
            <input type="text" name="" id="eyes-user-phone" placeholder="Enter your phone">
          </div>
          <!-- Test Container -->
          <div class="test-container" id="test-container">
            <!-- Progress Bar -->
            <div class="test-progress">
              <div class="progress-bar" id="test-progress-bar"></div>
            </div>

              <!-- Step 1 -->
            <div class="test-step active" data-step="1">
              <div class="test-options">
                <div class="test-option selected" data-test="vision">
                  <div>Vision Test</div>
                </div>
              </div>
              <div class="step-buttons">
                <div></div>
                <button class="btn btn-primary" id="test-next-1">Start Test</button>
              </div>
            </div> 

            <!-- Step 2 -->
            <div class="test-step" data-step="2">
              <div class="test-question">Can you clearly read the text below from your normal viewing distance?</div>
              <div style="text-align: center; font-size: 0.85rem; margin: 2rem 0; line-height: 1.5;">
                <div style="font-size: 1.5rem;">E</div>
                <div style="font-size: 1.2rem;">F P</div>
                <div style="font-size: 1rem;">T O Z</div>
                <div style="font-size: 0.85rem;">L P E D</div>
                <div style="font-size: 0.7rem;">P E C F D</div>
              </div>
              <div class="test-options">
                <div class="test-option" data-answer="yes">
                  <div>Yes, clearly</div>
                </div>
                <div class="test-option" data-answer="mostly">
                  <div>Mostly clear</div>
                </div>
                <div class="test-option" data-answer="no">
                  <div>No, it's blurry</div>
                </div>
              </div>
              <div class="step-buttons">
                <button class="btn btn-accent" id="test-prev-2">Previous</button>
                <button class="btn btn-primary" id="test-next-2">Next</button>
              </div>
            </div>

            <!-- Step 3 -->
            <div class="test-step" data-step="3">
              <div class="test-question">Do you experience any of these symptoms when reading or using screens?</div>
              <div class="test-options">
                <div class="test-option" data-answer="headache">
                  <div>Headaches</div>
                </div>
                <div class="test-option" data-answer="dryness">
                  <div>Dry eyes</div>
                </div>
                <div class="test-option" data-answer="strain">
                  <div>Eye strain</div>
                </div>
                <div class="test-option" data-answer="none">
                  <div>None of these</div>
                </div>
              </div>
              <div class="step-buttons">
                <button class="btn btn-accent" id="test-prev-3">Previous</button>
                <button class="btn btn-primary" id="test-next-3">Complete Test</button>
              </div>
            </div>
          </div>

          <!-- Test Results (initially hidden) -->
          <div class="test-results" id="test-results">
            <h3 style="margin-bottom: 1rem;">Your Test Results</h3>
            <div class="result-chart">Visual representation of results</div>
            <div class="result-message result-warning">
              You may have mild vision issues. Consider scheduling a professional eye exam.
            </div>
            <div class="health-tips">
              <div class="tip-title">Recommended Eye Care Tips:</div>
              <ul class="tip-list">
                <li>Take regular breaks using the 20-20-20 rule (every 20 minutes, look at something 20 feet away for 20
                  seconds)</li>
                <li>Ensure proper lighting when reading</li>
                <li>Maintain proper distance from screens</li>
                <li>Consider using blue light filters on digital devices</li>
              </ul>
            </div>
            <div class="button-group">
              <button class="btn btn-accent" id="save-results">Save Results</button>
              <button class="btn btn-primary" id="schedule-exam">Schedule Exam</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Appointments Service -->
      <div class="service-card" data-category="appointments">
        <div class="service-header">
          <h2 class="service-title">Appointments</h2>
          <p>Manage your appointments and reminders easily</p>
        </div>
        <div class="service-content">
          <!-- View Toggle -->
          <div class="form-group">
            <div class="specialty-selector">
              <div class="specialty-option active" data-view="calendar">Calendar View</div>
              <div class="specialty-option" data-view="list">My Appointments</div>
            </div>
          </div>

          <!-- Calendar View -->
          <div id="calendar-view">
            <!-- Interactive Calendar -->
            <div class="form-group">
              <label>Select Date</label>
              <div class="calendar">
                <div class="calendar-header">
                  <div class="calendar-nav" id="prev-month">&lt;</div>
                  <div class="calendar-title" id="current-month"></div>
                  <div class="calendar-nav" id="next-month">&gt;</div>
                </div>
                <div class="calendar-body">
                  <div class="weekday">Sun</div>
                  <div class="weekday">Mon</div>
                  <div class="weekday">Tue</div>
                  <div class="weekday">Wed</div>
                  <div class="weekday">Thu</div>
                  <div class="weekday">Fri</div>
                  <div class="weekday">Sat</div>
                  <div id="calendar-days"></div>
                </div>
              </div>

            </div>

            <!-- Appointment Form (shown after selecting date) -->
            <div class="appointment-form" id="appointment-form">
              <div class="form-group">
                <label>Available Time Slots</label>
                <div class="time-slots" id="time-slots">
                  <div class="time-slot" data-time="9:00">9:00 AM</div>
                  <div class="time-slot" data-time="10:00">10:00 AM</div>
                  <div class="time-slot unavailable" data-time="11:00">11:00 AM</div>
                  <div class="time-slot" data-time="1:00">1:00 PM</div>
                  <div class="time-slot" data-time="2:00">2:00 PM</div>
                  <div class="time-slot" data-time="3:00">3:00 PM</div>
                </div>
              </div>

              <div class="form-group">
                <label>Appointment Type</label>
                <select id="appointment-type">
                  <option value="checkup">Regular Check-up</option>
                  <option value="follow-up">Follow-up Visit</option>
                  <option value="emergency">Emergency Visit</option>
                  <option value="procedure">Procedure</option>
                </select>
              </div>

              <div class="form-group">
                <label>Additional Notes</label>
                <textarea id="appointment-notes" placeholder="Any specific concerns or questions..."></textarea>
              </div>

              <div class="button-group">
                <button class="btn btn-accent" id="cancel-appointment-form">Cancel</button>
                <button class="btn btn-primary" id="schedule-appointment">Schedule Appointment</button>
              </div>
            </div>
          </div>

          <!-- List View (initially hidden) -->
          <div id="list-view" style="display: none;">
            <div class="form-group">
              <label>Your Upcoming Appointments</label>
              <div class="appointment-list active">

                              <?php

                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM appointments WHERE user_id = $userid;";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {


                                      echo '<div class="appointment-item">';
                                      echo '  <div>';
                                      echo '    <div class="appointment-date">'.$row["appointment_date"].' - '.$row["appointment_time"].'</div>';
                                      echo '    <div class="appointment-details">'.$row["appointment_type"].'</div>';
                                      echo '  </div>';
                                      echo '  <div class="appointment-actions">';
                                      // echo '    <div class="appointment-action" data-id="'.$row["id"].'" data-action="edit">✏️</div>';
                                      echo '    <div class="appointment-action"><a href="db_pages/delete_appointment.php?id='.$row["id"].'">🗑️</a></div>';
                                      echo '  </div>';
                                      echo '</div>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No appointment found.</td></tr>";
                                }

                                $conn->close();  
                              ?> 
              </div>
            </div>
     
          </div>

          <div class="button-group">
            <button class="btn btn-primary" id="schedule-new">Schedule New</button>
            <button class="btn btn-accent" id="view-appointments">View My Appointments</button>
          </div>
        </div>
      </div>
      <script>
        const monthNames = [
          "January", "February", "March", "April", "May", "June",
          "July", "August", "September", "October", "November", "December"
        ];

        let currentDate = new Date();
        let selectedDay = null;

        function renderCalendar() {
          const calendarTitle = document.getElementById('current-month');
          const calendarDays = document.getElementById('calendar-days');

          const year = currentDate.getFullYear();
          const month = currentDate.getMonth();
          const firstDayOfMonth = new Date(year, month, 1).getDay();
          const daysInMonth = new Date(year, month + 1, 0).getDate();

          calendarTitle.textContent = `${monthNames[month]} ${year}`;
          calendarDays.innerHTML = '';

          // اضافة فراغات لبداية الأسبوع
          for (let i = 0; i < firstDayOfMonth; i++) {
            const emptyDiv = document.createElement('div');
            emptyDiv.classList.add('calendar-day', 'empty');
            calendarDays.appendChild(emptyDiv);
          }

          // اضافة الأيام الفعلية
          for (let day = 1; day <= daysInMonth; day++) {
            console.log(day);
            const dayDiv = document.createElement('div');
            dayDiv.classList.add('calendar-day');
            dayDiv.textContent = day;

            // // إذا اليوم هو اليوم الحالي
            // const today = new Date();
            // if (day === today.getDate() &&
            //     month === today.getMonth() &&
            //     year === today.getFullYear()) {
            //   dayDiv.classList.add('today');
            // }

            // تفعيل اختيار اليوم
            dayDiv.addEventListener('click', () => {
              document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('active'));
              dayDiv.classList.add('active');
              selectedDay = dayDiv;
            });

            calendarDays.appendChild(dayDiv);
          }
        }

        // التنقل بين الشهور
        document.getElementById('prev-month').addEventListener('click', () => {
          currentDate.setMonth(currentDate.getMonth() - 1);
          renderCalendar();
        });

        document.getElementById('next-month').addEventListener('click', () => {
          currentDate.setMonth(currentDate.getMonth() + 1);
          renderCalendar();
        });

        // تحميل التقويم عند البدء
        renderCalendar();
      </script>

  
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // ======== GENERAL FILTER FUNCTIONALITY ========
      const filterTabs = document.querySelectorAll('.filter-tab');
      const serviceCards = document.querySelectorAll('.service-card');

      filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
          // Remove active class from all tabs
          filterTabs.forEach(t => t.classList.remove('active'));

          // Add active class to clicked tab
          tab.classList.add('active');

          const filter = tab.getAttribute('data-filter');

          // Show/hide cards based on filter
          serviceCards.forEach(card => {
            if (filter === 'all') {
              card.style.display = 'flex';
            } else {
              const categories = card.getAttribute('data-category');
              if (categories && categories.includes(filter)) {
                card.style.display = 'flex';
              } else {
                card.style.display = 'none';
              }
            }
          });
        });
      });

      // ======== VIRTUAL TRY-ON FUNCTIONALITY ========
      // User type selection
      const userTypes = document.querySelectorAll('.user-type');
      const glassesGrids = {
        men: document.getElementById('men-glasses'),
        women: document.getElementById('women-glasses'),
        kids: document.getElementById('kids-glasses')
      };

      userTypes.forEach(type => {
        type.addEventListener('click', () => {
          userTypes.forEach(t => t.classList.remove('active'));
          type.classList.add('active');

          const userType = type.getAttribute('data-type');

          // Show the appropriate glasses grid
          Object.keys(glassesGrids).forEach(key => {
            if (key === userType) {
              glassesGrids[key].style.display = 'grid';
            } else {
              glassesGrids[key].style.display = 'none';
            }
          });
        });
      });

      // Camera functionality
      const cameraPlaceholder = document.getElementById('camera-placeholder');
      const cameraFeed = document.getElementById('camera-feed');
      const cameraToggle = document.getElementById('camera-toggle');
      let cameraActive = false;

      cameraToggle.addEventListener('click', () => {
        if (cameraActive) {
          // Turn off camera
          if (window.stream) {
            window.stream.getTracks().forEach(track => track.stop());
          }
          cameraFeed.style.display = 'none';
          cameraPlaceholder.style.display = 'flex';
          cameraActive = false;
        } else {
          // Turn on camera (if browser supports it)
          if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: true })
              .then(stream => {
                window.stream = stream;
                cameraFeed.srcObject = stream;
                cameraFeed.style.display = 'block';
                cameraPlaceholder.style.display = 'none';
                cameraActive = true;
              })
              .catch(err => {
                alert('Could not access camera: ' + err.message);
              });
          } else {
            alert('Your browser does not support camera access');
          }
        }
      });

      // Capture photo
      const capturePhoto = document.getElementById('capture-photo');

      capturePhoto.addEventListener('click', () => {
        if (cameraActive) {
          alert('Photo captured! You can now save it or add to favorites.');
        } else {
          alert('Please enable the camera first');
        }
      });

      // Glasses selection
      const glassesItems = document.querySelectorAll('.glasses-item');

      glassesItems.forEach(item => {
        item.addEventListener('click', () => {
          // Remove active class from all glasses in the same category
          const parent = item.parentElement;
          parent.querySelectorAll('.glasses-item').forEach(g => {
            g.classList.remove('active');
          });

          // Add active class to selected glasses
          item.classList.add('active');

          // If camera is active, we would apply filter/overlay here in a real implementation
          if (cameraActive) {
            const glassesType = item.getAttribute('data-glasses');
            alert(`Selected ${glassesType} glasses. In a real implementation, these would be overlaid on your camera feed.`);
          }
        });
      });

      // Save image and favorites functionality
      document.getElementById('save-image').addEventListener('click', () => {
        if (cameraActive) {
          alert('Image saved to your gallery!');
        } else {
          alert('Please take a photo first');
        }
      });

      document.getElementById('add-favorite').addEventListener('click', () => {
        const activeGlasses = document.querySelector('.glasses-item.active');
        if (activeGlasses) {
          const glassesType = activeGlasses.getAttribute('data-glasses');
          alert(`Added ${glassesType} glasses to your favorites!`);
        } else {
          alert('Please select a glasses style first');
        }
      });

      // ======== CONSULTATION FUNCTIONALITY ========
      // Specialty selection
      const specialtyOptions = document.querySelectorAll('.specialty-option');
      const doctorLists = {
        general: document.getElementById('doctor-list-general'),
        glaucoma: document.getElementById('doctor-list-glaucoma'),
        cataract: document.getElementById('doctor-list-cataract'),
        pediatric: document.getElementById('doctor-list-pediatric')
      };

      specialtyOptions.forEach(option => {
        option.addEventListener('click', () => {
          // If this is in the appointments view, handle differently
          if (option.hasAttribute('data-view')) {
            const view = option.getAttribute('data-view');
            document.querySelectorAll('[data-view]').forEach(v => v.classList.remove('active'));
            option.classList.add('active');

            if (view === 'calendar') {
              document.getElementById('calendar-view').style.display = 'block';
              document.getElementById('list-view').style.display = 'none';
            } else if (view === 'list') {
              document.getElementById('calendar-view').style.display = 'none';
              document.getElementById('list-view').style.display = 'block';
            }
            return;
          }

          // For consultation specialties
          specialtyOptions.forEach(o => {
            if (o.hasAttribute('data-specialty')) {
              o.classList.remove('active');
            }
          });
          option.classList.add('active');

          const specialty = option.getAttribute('data-specialty');

          // Show the appropriate doctor list
          Object.keys(doctorLists).forEach(key => {
            if (key === specialty) {
              doctorLists[key].style.display = 'block';
            } else {
              doctorLists[key].style.display = 'none';
            }
          });
        });
      });

      // Doctor selection
      const doctorItems = document.querySelectorAll('.doctor-item');

      doctorItems.forEach(item => {
        item.addEventListener('click', () => {
          const parent = item.parentElement;
          parent.querySelectorAll('.doctor-item').forEach(d => {
            d.classList.remove('active');
          });

          item.classList.add('active');

          const doctor = item.getAttribute('data-doctor');
          console.log(`Selected doctor: ${doctor}`);
        });
      });

      // Communication type
      const commOptions = document.querySelectorAll('.comm-option');

      commOptions.forEach(option => {
        option.addEventListener('click', () => {
          commOptions.forEach(o => o.classList.remove('active'));
          option.classList.add('active');

          const commType = option.getAttribute('data-comm');
          console.log(`Selected communication type: ${commType}`);
        });
      });

      // FAQ toggle
      const faqQuestions = document.querySelectorAll('.faq-question');

      faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
          const faqItem = question.parentElement;
          faqItem.classList.toggle('active');
        });
      });

      // Book appointment
      document.getElementById('book-consultation').addEventListener('click', () => {
        const selectedDoctor = document.querySelector('.doctor-item.active');
        const selectedComm = document.querySelector('.comm-option.active');
        const selectedSpecialty = document.querySelector('.specialty-option.active');
        const name = document.getElementById('user-name').value.trim();
        const phone = document.getElementById('user-phone').value.trim();

        if (!selectedDoctor || !selectedComm || !selectedSpecialty || !name || !phone) {
          alert('Please fill all required fields.');
          return;
        }

        const doctor = selectedDoctor.getAttribute('data-doctor');
        const doctor_id = selectedDoctor.getAttribute('data-id-doctor');
        const commType = selectedComm.getAttribute('data-comm');
        const specialty = selectedSpecialty.getAttribute('data-specialty');

        const formData = new FormData();
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('doctor', doctor);
        formData.append('doctor_ID', doctor_id);
        formData.append('specialty', specialty);
        formData.append('communication_type', commType);

          fetch('db_pages/save_consultation.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.json()) // نتعامل الآن مع JSON
          .then(data => {
            if (data.success) {
              if(commType == 'chat'){
                window.location.href = 'chat.php?consultation_id=' + data.consultation_id + '&sender_type=patient&sender_id=<?php echo $userid; ?>';
              }else{
                alert('You will be contacted Video Call as soon as possible When the doctor is free of ohters consultation.')
              }
            } else {
              alert(data.message || 'Error while saving data.');
            }
          })
          .catch(err => {
            console.error(err);
            alert('Something went wrong!');
          });

      });



      // ======== MEDICATION FUNCTIONALITY ========
      // Search with suggestions
      const medSearch = document.getElementById('medication-search');
      const medSuggestions = document.getElementById('med-suggestions');
      const suggestions = document.querySelectorAll('.search-suggestion');

      medSearch.addEventListener('focus', () => {
        medSuggestions.style.display = 'block';
      });

      medSearch.addEventListener('input', () => {
        const searchTerm = medSearch.value.toLowerCase();

        suggestions.forEach(suggestion => {
          const text = suggestion.textContent.toLowerCase();
          if (text.includes(searchTerm)) {
            suggestion.style.display = 'block';
          } else {
            suggestion.style.display = 'none';
          }
        });
      });

      document.addEventListener('click', (e) => {
        if (!medSearch.contains(e.target) && !medSuggestions.contains(e.target)) {
          medSuggestions.style.display = 'none';
        }
      });

      suggestions.forEach(suggestion => {
        suggestion.addEventListener('click', () => {
          medSearch.value = suggestion.textContent.split(' (')[0]; // Get just the medication name
          medSuggestions.style.display = 'none';
        });
      });

      // Location checking
      document.getElementById('check-location').addEventListener('click', () => {
        const zipCode = document.getElementById('zip-code').value;
        if (zipCode && zipCode.length >= 5) {
          alert(`Checked availability for medications near ${zipCode}. Results updated!`);
        } else {
          alert('Please enter a valid ZIP code');
        }
      });

      // Prescription upload
      const uploadArea = document.getElementById('prescription-upload');
      const fileInput = document.getElementById('prescription-file');
      const fileInfo = document.getElementById('uploaded-file-info');

      uploadArea.addEventListener('click', () => {
        fileInput.click();
      });

      fileInput.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
          const file = fileInput.files[0];
          fileInfo.innerHTML = `
            <div class="uploaded-file">
              <span>${file.name}</span>
              <span class="file-delete"> </span>
            </div>
          `;

          // Add delete functionality
          const deleteBtn = fileInfo.querySelector('.file-delete');
          deleteBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.value = '';
            fileInfo.innerHTML = '';
          });
        }
      });

      // Drag and drop
      uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
      });

      uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
      });

      uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');

        if (e.dataTransfer.files.length > 0) {
          fileInput.files = e.dataTransfer.files;
          const file = e.dataTransfer.files[0];
          fileInfo.innerHTML = `
            <div class="uploaded-file">
              <span>${file.name}</span>
              <span class="file-delete"> </span>
            </div>
          `;

          // Add delete functionality
          const deleteBtn = fileInfo.querySelector('.file-delete');
          deleteBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.value = '';
            fileInfo.innerHTML = '';
          });
        }
      });

      // Toggle reminder
      const reminderToggle = document.getElementById('reminder-toggle');

      reminderToggle.addEventListener('click', () => {
        reminderToggle.classList.toggle('active');
      });

      // ======== SELF-EXAMINATION FUNCTIONALITY ========
      const testContainer = document.getElementById('test-container');
      const testResults = document.getElementById('test-results');
      const progressBar = document.getElementById('test-progress-bar');
      const testSteps = document.querySelectorAll('.test-step');
      let currentStep = 1;
      let selectedTest = '';

      // Update progress bar
      function updateProgress() {
        const progress = (currentStep / testSteps.length) * 100;
        progressBar.style.width = `${progress}%`;
      }

      // Show specific step
      function showStep(step) {
        testSteps.forEach(s => {
          s.classList.remove('active');
        });

        document.querySelector(`.test-step[data-step="${step}"]`).classList.add('active');
        currentStep = step;
        updateProgress();
      }

      // Test option selection
      const testOptions = document.querySelectorAll('.test-option');

      let visionResult = '';
      let symptomResult = '';
      testOptions.forEach(option => {
        option.addEventListener('click', () => {
          const siblings = option.parentElement.querySelectorAll('.test-option');
          siblings.forEach(sib => sib.classList.remove('selected'));
          option.classList.add('selected');

          const step = option.closest('.test-step').dataset.step;
          // حفظ النتائج حسب الخطوة
          if (step === "2") {
            visionResult = option.getAttribute('data-answer');
          } else if (step === "3") {
            symptomResult = option.getAttribute('data-answer');
          }
        });
      });


      // Next and previous buttons
      document.getElementById('test-next-1').addEventListener('click', () => {
        const selected = document.querySelector('.test-step[data-step="1"] .test-option.selected');
        if (selected) {
          showStep(2);
        } else {
          alert('Please select a test to continue');
        }
      });

      document.getElementById('test-next-2').addEventListener('click', () => {
        const selected = document.querySelector('.test-step[data-step="2"] .test-option.selected');
        if (selected) {
          showStep(3);
        } else {
          alert('Please select an answer to continue');
        }
      });

      document.getElementById('test-prev-2').addEventListener('click', () => {
        showStep(1);
      });

      document.getElementById('test-prev-3').addEventListener('click', () => {
        showStep(2);
      });


      document.getElementById('test-next-3').addEventListener('click', () => {
        const selected = document.querySelector('.test-step[data-step="3"] .test-option.selected');
        if (selected) {
          // تحليل النتائج (منطقي وواقعي بشكل بسيط)
          let message = '';
          let level = '';
          if (visionResult === 'no' || symptomResult === 'headache' || symptomResult === 'strain') {
            message = "You may have mild vision issues. Consider scheduling a professional eye exam.";
            level = 'warning';
          } else if (visionResult === 'mostly' || symptomResult === 'dryness') {
            message = "Your vision is mostly fine, but it's good to monitor regularly.";
            level = 'info';
          } else {
            message = "Your vision appears healthy. Keep up the good habits!";
            level = 'success';
          }

          // عرض النتائج
          const testResults = document.getElementById('test-results');
          testContainer.style.display = 'none';
          testResults.style.display = 'block';

          // تعيين النتيجة في الصفحة
          const resultMessage = testResults.querySelector('.result-chart');
          resultMessage.textContent = message;
          resultMessage.className = 'result-message result-' + level;

          // تخزين البيانات داخل الـ DOM لسهولة الحفظ لاحقًا
          testResults.dataset.vision = visionResult;
          testResults.dataset.symptom = symptomResult;
          testResults.dataset.summary = message;
        } else {
          alert('Please select an answer to continue');
        }
      });


      document.getElementById('save-results').addEventListener('click', () => {

        const name = document.getElementById('eyes-user-name').value.trim();
        const phone = document.getElementById('eyes-user-phone').value.trim();

        const testType = selectedTest;
        const vision = testResults.dataset.vision;
        const symptom = testResults.dataset.symptom;
        const summary = testResults.dataset.summary;

        fetch('db_pages/save_test_eyes_result.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `user_name=${name}&user_phone=${phone}&test_type=${testType}&vision_result=${vision}&symptom_result=${symptom}&summary=${summary}`
        })
          .then(response => response.json())
          .then(data => {
            if (data.status === "success") {
              alert("Results saved!");
              // حفظ test_id داخل العنصر
              testResults.dataset.testId = data.test_id;
            } else {
              alert("Error saving test.");
            }
          });
      });


      document.getElementById('schedule-exam').addEventListener('click', () => {
        const reminderDate = prompt("Enter the date to be reminded (YYYY-MM-DD):");
        const note = "Eye exam reminder";

        // نحتاج إلى الـ test_id من عملية حفظ النتائج
        const testId = testResults.dataset.testId;

        if (!testId) {
          alert("Please save your results first before adding a reminder.");
          return;
        }

        fetch('db_pages/save_reminder.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `test_id=${testId}&reminder_date=${reminderDate}&note=${note}`
        })
          .then(res => res.json())
          .then(rem => {
            if (rem.status === "success") {
              alert("Reminder has been set successfully!");
            } else {
              alert("Failed to save reminder.");
            }
          });
      });


      // ======== APPOINTMENTS FUNCTIONALITY ========
      // Calendar generation
      function generateCalendar() {
        const calendarBody = document.querySelector('.calendar-body');
        const calendarTitle = document.getElementById('current-month');

        // Clear existing days
        const weekdays = calendarBody.querySelectorAll('.weekday');
        calendarBody.innerHTML = '';

        // Add back weekday headers
        weekdays.forEach(day => {
          calendarBody.appendChild(day);
        });

        // Get current date
        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();

        // Set calendar title
        const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        calendarTitle.textContent = `${monthNames[currentMonth]} ${currentYear}`;

        // Get first day of the month and total days
        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

        // Add empty cells for days before the first of the month
        for (let i = 0; i < firstDay; i++) {
          const emptyDay = document.createElement('div');
          emptyDay.className = 'calendar-day other-month';
          calendarBody.appendChild(emptyDay);
        }

        // Add days of the month
        for (let i = 1; i <= daysInMonth; i++) {
          const day = document.createElement('div');
          day.className = 'calendar-day';
          day.textContent = i;

          // Mark current day
          if (i === now.getDate()) {
            day.classList.add('active');
          }

          // Mark days with available appointments (just for demo)
          if (i % 3 === 0) {
            day.classList.add('available');
          }

          // Day click handler
          day.addEventListener('click', () => {
            // Remove active class from all days
            document.querySelectorAll('.calendar-day').forEach(d => {
              if (d.classList.contains('other-month')) return;
              d.classList.remove('active');
            });

            // Add active class to clicked day
            day.classList.add('active');

            // Show appointment form
            document.getElementById('appointment-form').classList.add('active');
          });

          calendarBody.appendChild(day);
        }
      }

      // Generate calendar on load
      generateCalendar();


      // Time slot selection
      const timeSlots = document.querySelectorAll('.time-slot:not(.unavailable)');

      timeSlots.forEach(slot => {
        slot.addEventListener('click', () => {
          timeSlots.forEach(s => s.classList.remove('active'));
          slot.classList.add('active');
        });
      });

      // Appointment form handlers
      document.getElementById('cancel-appointment-form').addEventListener('click', () => {
        document.getElementById('appointment-form').classList.remove('active');
      });




      document.getElementById('schedule-appointment').addEventListener('click', () => {
        const selectedTime = document.querySelector('.time-slot.active');
        const selectedType = document.getElementById('appointment-type').value;
        const notes = document.getElementById('appointment-notes').value;
        const selectedDay = document.querySelector('.calendar-day.active');

        if (!selectedTime || !selectedDay) {
          alert('Please select both a date and a time.');
          return;
        }

        // استخراج اليوم
        const day = parseInt(selectedDay.textContent);

        // استخراج الشهر والسنة من عنوان التقويم
        const titleText = document.getElementById('current-month').textContent;
        const [monthName, yearStr] = titleText.split(' ');
        const monthIndex = [
          "January", "February", "March", "April", "May", "June",
          "July", "August", "September", "October", "November", "December"
        ].indexOf(monthName);

        const year = parseInt(yearStr);
        const date = new Date(year, monthIndex, day);
        const formattedDate = date.toISOString().split('T')[0]; // YYYY-MM-DD
        // console.log(selectedTime.dataset.time);
        // console.log(selectedType);
        // console.log(notes);
        // console.log(formattedDate);
        fetch('db_pages/save_appointment.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `date=${formattedDate}&time=${selectedTime.dataset.time}&type=${selectedType}&notes=${notes}`
        })
          .then(res => res.text())
          .then(data => {
            if (data.trim() === 'success') {
              alert('Appointment saved successfully!');
              location.reload();
            }
          })
          .catch(err => {
            alert('Fetch error: ' + err);
          });
      });


      document.getElementById('view-appointments').addEventListener('click', () => {
        document.querySelectorAll('[data-view]').forEach(v => v.classList.remove('active'));
        document.querySelector('[data-view="list"]').classList.add('active');
        document.getElementById('calendar-view').style.display = 'none';
        document.getElementById('list-view').style.display = 'block';


      });




      // View toggle buttons
      document.getElementById('schedule-new').addEventListener('click', () => {
        document.querySelectorAll('[data-view]').forEach(v => v.classList.remove('active'));
        document.querySelector('[data-view="calendar"]').classList.add('active');
        document.getElementById('calendar-view').style.display = 'block';
        document.getElementById('list-view').style.display = 'none';
      });


      // Appointment actions
      const appointmentActions = document.querySelectorAll('.appointment-action');

      appointmentActions.forEach(action => {
        action.addEventListener('click', () => {
          const actionType = action.getAttribute('data-action');
          const appointment = action.closest('.appointment-item');
          const date = appointment.querySelector('.appointment-date').textContent;

          if (actionType === 'edit') {
            alert(`Edit appointment: ${date}`);
          } else if (actionType === 'delete') {
            if (confirm(`Are you sure you want to cancel your appointment on ${date}?`)) {
              appointment.style.display = 'none';
              alert('Appointment cancelled');
            }
          }
        });
      });


   



    });
  </script>
</body>

</html>