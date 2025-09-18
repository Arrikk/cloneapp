<?php
namespace Core\Enums;

class Types {
    const USER = 'user';
    const ADMIN = 'admin';
    const LOGIN = 'login';
    const REGISTER ='register';
    const UPLOAD_FILE = 'upload_file';
    const UPDATE_FILE = 'update_file';
    const DELETE_FILE = 'delete_file';
    const UPDATE_USER = 'update_user';
    const DELETE_USER = 'delete_user';
    const RESET_PASSWORD = 'reset_password';
    const UPDATE_CATEGORY = 'update_category';
    const DELETE_CATEGORY = 'delete_category';
    const DOCUMENT_SENT = 'document_sent';
    const DOCUMENT_VIEWED = 'document_viewed';
    const DOCUMENT_SIGNED = 'document_signed';
    const DOWNLOAD_SIGNATURE = 'download_signature';
}