pipeline {
    agent any
    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }
        stage('Deploy with Ansible') {
            steps {
                // On utilise le plugin Ansible
                // Note : On ajoute une option pour ignorer la vérification des clés SSH (Host Key Checking)
                ansiblePlaybook(
                    playbook: 'deploy_app_locale.yml',
                    inventory: 'hosts',
                    colorized: true,
                    extraVars: [ansible_ssh_common_args: '-o StrictHostKeyChecking=no']
                )
            }
        }
    }
}
